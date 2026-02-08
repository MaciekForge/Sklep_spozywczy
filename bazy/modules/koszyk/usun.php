<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Sprawdzenie uprawnień
if ($_SESSION['rola_id'] != 2) {
    header("Location: ../../index.php");
    exit;
}

// Sprawdzenie czy przekazano ID produktu
if (isset($_GET['id'])) {
    $user_id = $_SESSION['user_id'];
    $produkt_id = (int)$_GET['id'];

    // 1. Najpierw znajdujemy ID aktywnego koszyka tego użytkownika
    $stmt_k = $conn->prepare("SELECT koszyk_id FROM koszyk_online WHERE user_id = ? AND status = 'Aktywny' LIMIT 1");
    $stmt_k->bind_param("i", $user_id);
    $stmt_k->execute();
    $res_k = $stmt_k->get_result()->fetch_assoc();

    if ($res_k) {
        $koszyk_id = $res_k['koszyk_id'];

        // 2. Usuwamy konkretny produkt z tego koszyka
        $stmt_d = $conn->prepare("DELETE FROM produkty_w_koszyku WHERE koszyk_id = ? AND produkt_id = ?");
        $stmt_d->bind_param("ii", $koszyk_id, $produkt_id);
        
        if ($stmt_d->execute()) {
            // Sukces - wracamy do koszyka
            header("Location: koszyk.php?msg=deleted");
            exit;
        }
    }
}

// Jeśli coś poszło nie tak lub brak ID, po prostu wracamy
header("Location: koszyk.php");
exit;