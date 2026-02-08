<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tid = (int)$_POST['transakcja_id'];
    $kod = $_POST['kod_kreskowy'];
    $ilosc_nowa = (int)$_POST['ilosc'];

    // 1. Szukamy produktu po kodzie kreskowym
    $sql = "SELECT produkt_id, cena, dostepna_ilosc FROM produkty WHERE kod_kreskowy = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kod);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();

    if ($prod) {
        $pid = $prod['produkt_id'];
        $cena = $prod['cena'];
        $stan_magazynowy = $prod['dostepna_ilosc'];

        // SPRAWDZENIE: Czy mamy tyle na stanie?
        if ($stan_magazynowy < $ilosc_nowa) {
             die("Błąd: Brak wystarczającej ilości na stanie! Dostępne: " . $stan_magazynowy);
        }

        // 2. SPRAWDZAMY CZY PRODUKT JUŻ JEST NA TYM PARAGONIE
        $sql_check = "SELECT pozycja_id, ilosc FROM pozycje_paragonu WHERE id_transakcji = ? AND produkt_id = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("ii", $tid, $pid);
        $stmt_check->execute();
        $istniejaca_pozycja = $stmt_check->get_result()->fetch_assoc();

        $conn->begin_transaction();
        try {
            if ($istniejaca_pozycja) {
                // JEŚLI ISTNIEJE: Sumujemy ilość w tabeli pozycje_paragonu
                $nowa_laczna_ilosc = $istniejaca_pozycja['ilosc'] + $ilosc_nowa;
                $upd = $conn->prepare("UPDATE pozycje_paragonu SET ilosc = ? WHERE pozycja_id = ?");
                $upd->bind_param("ii", $nowa_laczna_ilosc, $istniejaca_pozycja['pozycja_id']);
                $upd->execute();
            } else {
                // JEŚLI NIE ISTNIEJE: Wstawiamy nowy wiersz
                $ins = $conn->prepare("INSERT INTO pozycje_paragonu (id_transakcji, produkt_id, ilosc, cena_jednostkowa_sprzedazy) VALUES (?, ?, ?, ?)");
                $ins->bind_param("iiid", $tid, $pid, $ilosc_nowa, $cena);
                $ins->execute();
            }

            // 3. AKTUALIZACJA STANU: Zdejmujemy towar z półki (tabela produkty)
            $upd_stock = $conn->prepare("UPDATE produkty SET dostepna_ilosc = dostepna_ilosc - ? WHERE produkt_id = ?");
            $upd_stock->bind_param("ii", $ilosc_nowa, $pid);
            $upd_stock->execute();

            $conn->commit();
            header("Location: kasa.php");
        } catch (Exception $e) {
            $conn->rollback();
            die("Błąd bazy danych: " . $e->getMessage());
        }
    } else {
        die("Produkt o kodzie $kod nie istnieje!");
    }
}