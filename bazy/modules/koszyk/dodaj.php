<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Sprawdzenie uprawnień - tylko Klient (2)
if ($_SESSION['rola_id'] != 2) {
    header("Location: ../../index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $produkt_id = (int)$_POST['produkt_id'];
    $ilosc = (int)$_POST['ilosc'];

    // Podstawowa walidacja ilości
    if ($ilosc <= 0) {
        header("Location: produkty.php?error=invalid_qty");
        exit;
    }

    $conn->begin_transaction();

    try {
        // 1. Pobranie lub utworzenie aktywnego koszyka
        $sql_koszyk = "SELECT koszyk_id FROM koszyk_online WHERE user_id = ? AND status = 'Aktywny' LIMIT 1";
        $stmt_k = $conn->prepare($sql_koszyk);
        $stmt_k->bind_param("i", $user_id);
        $stmt_k->execute();
        $res_k = $stmt_k->get_result()->fetch_assoc();

        if ($res_k) {
            $koszyk_id = $res_k['koszyk_id'];
        } else {
            $sql_new_k = "INSERT INTO koszyk_online (user_id, status) VALUES (?, 'Aktywny')";
            $stmt_nk = $conn->prepare($sql_new_k);
            $stmt_nk->bind_param("i", $user_id);
            $stmt_nk->execute();
            $koszyk_id = $conn->insert_id;
        }

        // 2. Sprawdzenie czy produkt jest już w tym koszyku
        // Używamy koszyk_id zamiast id, którego nie ma w tabeli
        $sql_check = "SELECT ilosc FROM produkty_w_koszyku WHERE koszyk_id = ? AND produkt_id = ?";
        $stmt_c = $conn->prepare($sql_check);
        $stmt_c->bind_param("ii", $koszyk_id, $produkt_id);
        $stmt_c->execute();
        $istnieje = $stmt_c->get_result()->fetch_assoc();

        if ($istnieje) {
            // Jeśli produkt już jest, zwiększamy jego ilość
            $sql_upd = "UPDATE produkty_w_koszyku SET ilosc = ilosc + ? WHERE koszyk_id = ? AND produkt_id = ?";
            $stmt_u = $conn->prepare($sql_upd);
            $stmt_u->bind_param("iii", $ilosc, $koszyk_id, $produkt_id);
            $stmt_u->execute();
        } else {
            // Jeśli to nowy produkt w koszyku, dodajemy wiersz
            $sql_ins = "INSERT INTO produkty_w_koszyku (koszyk_id, produkt_id, ilosc) VALUES (?, ?, ?)";
            $stmt_i = $conn->prepare($sql_ins);
            $stmt_i->bind_param("iii", $koszyk_id, $produkt_id, $ilosc);
            $stmt_i->execute();
        }

        $conn->commit();
        header("Location: produkty.php?ok=1");
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        // W razie błędu wracamy z komunikatem
        header("Location: produkty.php?error=db_error");
        exit;
    }
} else {
    // Jeśli ktoś wejdzie bezpośrednio w plik bez POST
    header("Location: produkty.php");
    exit;
}