<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 2 || $_SERVER['REQUEST_METHOD'] != 'POST') {
    exit("Brak dostępu");
}

$user_id = $_SESSION['user_id'];
$produkt_id = (int)$_POST['produkt_id'];
$nowa_ilosc = (int)$_POST['nowa_ilosc'];

if ($nowa_ilosc > 0) {
    $stmt_k = $conn->prepare("SELECT koszyk_id FROM koszyk_online WHERE user_id = ? AND status = 'Aktywny'");
    $stmt_k->bind_param("i", $user_id);
    $stmt_k->execute();
    $res_k = $stmt_k->get_result()->fetch_assoc();

    if ($res_k) {
        $koszyk_id = $res_k['koszyk_id'];
        $stmt_u = $conn->prepare("UPDATE produkty_w_koszyku SET ilosc = ? WHERE koszyk_id = ? AND produkt_id = ?");
        $stmt_u->bind_param("iii", $nowa_ilosc, $koszyk_id, $produkt_id);
        $stmt_u->execute();
        echo "ok"; // Informacja zwrotna dla skryptu JS
    }
}