<?php
session_start(); // Musimy zastartować sesję, aby móc ją zamknąć

// 1. Czyścimy wszystkie zmienne sesyjne
$_SESSION = array();

// 2. Jeśli sesja używa ciasteczek (standard), usuwamy ciasteczko sesji z przeglądarki
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Całkowicie niszczymy sesję na serwerze
session_destroy();

// 4. Przekierowujemy do strony logowania
header("Location: login.php");
exit;
?>