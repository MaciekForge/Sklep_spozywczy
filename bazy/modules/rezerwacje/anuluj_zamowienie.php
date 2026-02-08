<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 3 && $_SESSION['rola_id'] != 1) { exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['zamowienie_id'])) {
    $id = (int)$_POST['zamowienie_id'];

    $conn->begin_transaction();

    try {
        // 1. Pobierz produkty z tego zamówienia, aby wiedzieć ile zwrócić na stan
        // Korzystamy z powiązania przez koszyk_id
        $sql_get_items = "SELECT pwk.produkt_id, pwk.ilosc 
                          FROM zamowienia z
                          JOIN produkty_w_koszyku pwk ON z.koszyk_id = pwk.koszyk_id
                          WHERE z.zamowienia_id = ?";
        $stmt_items = $conn->prepare($sql_get_items);
        $stmt_items->bind_param("i", $id);
        $stmt_items->execute();
        $items = $stmt_items->get_result();

        // 2. Zwróć towary na magazyn
        while ($row = $items->fetch_assoc()) {
            $update_stock = "UPDATE produkty SET dostepna_ilosc = dostepna_ilosc + ? WHERE produkt_id = ?";
            $stmt_stock = $conn->prepare($update_stock);
            $stmt_stock->bind_param("ii", $row['ilosc'], $row['produkt_id']);
            $stmt_stock->execute();
        }

        // 3. Zmień status zamówienia na 'Anulowane'
        $sql_cancel = "UPDATE zamowienia SET STATUS = 'Anulowane' WHERE zamowienia_id = ?";
        $stmt_cancel = $conn->prepare($sql_cancel);
        $stmt_cancel->bind_param("i", $id);
        $stmt_cancel->execute();

        $conn->commit();
        header("Location: lista.php?msg=anulowano");
    } catch (Exception $e) {
        $conn->rollback();
        die("Błąd podczas anulowania: " . $e->getMessage());
    }
}