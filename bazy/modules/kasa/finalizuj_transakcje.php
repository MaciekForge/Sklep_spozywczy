<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tid = (int)$_POST['transakcja_id'];
    $typ_platnosci = $_POST['typ_platnosci'];
    $kwota = (float)$_POST['kwota_calkowita'];
    $user_id = $_SESSION['user_id'];

    $conn->begin_transaction();

    try {
        // 1. Pobierz produkty, aby zdjąć ze stanu
        $res = $conn->prepare("SELECT produkt_id, ilosc FROM pozycje_paragonu WHERE id_transakcji = ?");
        $res->bind_param("i", $tid);
        $res->execute();
        $items = $res->get_result();

        while ($row = $items->fetch_assoc()) {
            $pid = $row['produkt_id'];
            $ilosc = $row['ilosc'];

            $upd = $conn->prepare("UPDATE produkty SET dostepna_ilosc = dostepna_ilosc - ? WHERE produkt_id = ? AND dostepna_ilosc >= ?");
            $upd->bind_param("iii", $ilosc, $pid, $ilosc);
            $upd->execute();

            if ($upd->affected_rows == 0) {
                throw new Exception("Brak wystarczającej ilości towaru w magazynie (ID produktu: $pid).");
            }
        }

        // 2. Aktualizacja transakcji - teraz kolumna kwota_calkowita już istnieje
        $sql_fin = "UPDATE transakcje_kasowe SET typ_platnosci = ?, kwota_calkowita = ? WHERE transakcja_id = ?";
        $fin = $conn->prepare($sql_fin);
        
        if (!$fin) {
            throw new Exception("Błąd SQL: " . $conn->error);
        }

        $fin->bind_param("sdi", $typ_platnosci, $kwota, $tid);
        $fin->execute();

        // 3. Wpis do dziennika (zgodnie z Twoim TIMESTAMP w bazie)
        $log_msg = "Sprzedaż zakończona. Paragon #$tid, Kwota: " . number_format($kwota, 2) . " zł";
        $log = $conn->prepare("INSERT INTO dziennik_aktywnosci (user_id, typ_akcji, opis) VALUES (?, 'Sprzedaż', ?)");
        $log->bind_param("is", $user_id, $log_msg);
        $log->execute();

        $conn->commit();
        header("Location: kasa.php?msg=success");

    } catch (Exception $e) {
        $conn->rollback();
        die("Błąd krytyczny: " . $e->getMessage());
    }
}