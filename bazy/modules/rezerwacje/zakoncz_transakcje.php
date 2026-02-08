<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['zamowienie_id'])) {
    $id = (int)$_POST['zamowienie_id'];

    // Zmieniamy status na 'Zakończone'. 
    // Dzięki temu warunek w lista.php (który szuka tylko 'Nowe' i 'Zrealizowane') 
    // przestanie widzieć to zamówienie.
    $sql = "UPDATE zamowienia SET STATUS = 'Zakończone' WHERE zamowienia_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Czyścimy sesję koszyka kasy po sukcesie
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        unset($_SESSION['koszyk']);

        // Przekierowanie z powrotem na listę - teraz zamówienie #id już tam nie będzie widoczne
        header("Location: lista.php?msg=success_closed");
        exit;
    } else {
        die("Błąd bazy danych: " . $conn->error);
    }
}