<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 2) { header("Location: ../../index.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $metoda_dostawy = $_POST['metoda_dostawy'];
    $metoda_platnosci = $_POST['metoda_platnosci'];
    $adres_dostawy = ($metoda_dostawy === 'wysylka') ? $_POST['adres_dostawy'] : 'Odbiór osobisty';

    // 1. Znajdź aktywny koszyk
    $check_koszyk = $conn->query("SELECT koszyk_id FROM koszyk_online WHERE user_id = $user_id AND status = 'aktywny'");
    if ($check_koszyk->num_rows == 0) { die("Błąd: Koszyk jest pusty."); }
    $koszyk_id = $check_koszyk->fetch_assoc()['koszyk_id'];

    // 2. Pobierz produkty z koszyka i oblicz sumę
    $sql_produkty = "SELECT pwk.produkt_id, pwk.ilosc, p.nazwa, p.cena, p.dostepna_ilosc 
                     FROM produkty_w_koszyku pwk 
                     JOIN produkty p ON pwk.produkt_id = p.produkt_id 
                     WHERE pwk.koszyk_id = $koszyk_id";
    $res_produkty = $conn->query($sql_produkty);
    
    $suma = 0;
    $items = [];
    while ($row = $res_produkty->fetch_assoc()) {
        // SPRAWDZENIE STANU PRZED ZAKUPEM
        if ($row['ilosc'] > $row['dostepna_ilosc']) {
            die("Błąd: Produkt '" . $row['nazwa'] . "' wyprzedał się w międzyczasie. Dostępne: " . $row['dostepna_ilosc']);
        }
        $suma += ($row['ilosc'] * $row['cena']);
        $items[] = $row;
    }

    $conn->begin_transaction();

    try {
        // 3. Wstaw zamówienie
        $sql_order = "INSERT INTO zamowienia (user_id, koszyk_id, data_zamowienia, kwota, STATUS) 
                      VALUES (?, ?, NOW(), ?, 'Nowe')";
        $stmt = $conn->prepare($sql_order);
        $stmt->bind_param("iid", $user_id, $koszyk_id, $suma);
        $stmt->execute();
        $zamowienie_id = $conn->insert_id;

        // 4. AKTUALIZACJA STANÓW MAGAZYNOWYCH (ZDEJMOWANIE ILOŚCI)
        foreach ($items as $item) {
            $p_id = $item['produkt_id'];
            $kupiona_ilosc = $item['ilosc'];
            
            $sql_update_stock = "UPDATE produkty SET dostepna_ilosc = dostepna_ilosc - ? WHERE produkt_id = ?";
            $stmt_stock = $conn->prepare($sql_update_stock);
            $stmt_stock->bind_param("ii", $kupiona_ilosc, $p_id);
            $stmt_stock->execute();
        }

        // 5. Zamknij koszyk
        $sql_upd_koszyk = "UPDATE koszyk_online SET metoda_dostawy = ?, adres_dostawy = ?, status = 'zamkniety' WHERE koszyk_id = ?";
        $stmt_upd = $conn->prepare($sql_upd_koszyk);
        $stmt_upd->bind_param("ssi", $metoda_dostawy, $adres_dostawy, $koszyk_id);
        $stmt_upd->execute();

        // 6. BLIK do kasy
        if ($metoda_platnosci === 'blik') {
            $sql_blik = "INSERT INTO transakcje_kasowe (id_pracownika, data_transakcji, typ_platnosci, kwota_calkowita) 
                         VALUES (NULL, NOW(), 'BLIK Online', ?)";
            $stmt_blik = $conn->prepare($sql_blik);
            $stmt_blik->bind_param("d", $suma);
            $stmt_blik->execute();
        }

        $conn->commit();
        header("Location: sukces.php?id=" . $zamowienie_id);
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        die("Błąd krytyczny: " . $e->getMessage());
    }
}
?>