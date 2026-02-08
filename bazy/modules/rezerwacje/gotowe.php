<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['zamowienie_id'])) {
    $id = (int)$_POST['zamowienie_id'];

    // 1. Sprawdzamy metodę dostawy
    $sql_check = "SELECT ko.metoda_dostawy, z.kwota, z.user_id 
                  FROM zamowienia z 
                  JOIN koszyk_online ko ON z.koszyk_id = ko.koszyk_id 
                  WHERE z.zamowienia_id = ?";
    $stmt = $conn->prepare($sql_check);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    $conn->begin_transaction();
    try {
        if ($data['metoda_dostawy'] === 'wysylka') {
            // SCENARIUSZ A: WYSYŁKA
            // Skoro to wysyłka, to już jest opłacone kartą. Tylko zmieniamy status na 'Wysłane'.
            // Zamówienie zniknie z liczników, bo index.php szuka tylko 'Nowe' i 'Zrealizowane'.
            $stmt_upd = $conn->prepare("UPDATE zamowienia SET STATUS = 'Wysłane' WHERE zamowienia_id = ?");
            $stmt_upd->bind_param("i", $id);
            $stmt_upd->execute();
        } else {
            // SCENARIUSZ B: ODBIÓR OSOBISTY
            // 1. Zmieniamy status na 'Zrealizowane' (trafi do licznika "Gotowe do odbioru")
            // Dopiero gdy klient fizycznie przyjdzie, wykonasz krok finalny (Transakcja Kasowa)
            $stmt_upd = $conn->prepare("UPDATE zamowienia SET STATUS = 'Zrealizowane' WHERE zamowienia_id = ?");
            $stmt_upd->bind_param("i", $id);
            $stmt_upd->execute();
        }

        $conn->commit();
        header("Location: lista.php?msg=success");
    } catch (Exception $e) {
        $conn->rollback();
        die("Błąd: " . $e->getMessage());
    }
}