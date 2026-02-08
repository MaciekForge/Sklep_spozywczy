<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /login.php");
    exit;
}

function requireRole(array $roles) {
    if (!in_array($_SESSION['rola_id'], $roles)) {
        header("Location: /brak_dostepu.php");
        exit;
    }
}

