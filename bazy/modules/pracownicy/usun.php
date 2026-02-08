<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 1) { exit("Brak uprawnień"); }

if (isset($_GET['id'])) {
    $id_do_usuniecia = (int)$_GET['id'];

    // Blokada usunięcia samego siebie
    if ($id_do_usuniecia == $_SESSION['user_id']) {
        header("Location: lista.php?error=self_delete");
        exit;
    }

    $stmt = $conn->prepare("DELETE FROM uzytkownicy WHERE user_id = ? AND rola_id IN (1, 3)");
    $stmt->bind_param("i", $id_do_usuniecia);

    if ($stmt->execute()) {
        header("Location: lista.php?msg=deleted");
    } else {
        header("Location: lista.php?error=db_error");
    }
}