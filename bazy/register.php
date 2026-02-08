<?php
require_once "config/db.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login  = trim($_POST['login'] ?? '');
    $haslo  = $_POST['haslo'] ?? '';
    $imie   = trim($_POST['imie'] ?? '');
    $nazw   = trim($_POST['nazwisko'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $tel    = trim($_POST['numer_telefonu'] ?? '');

    if ($login === '' || $haslo === '') {
        $error = "Login i hasło są wymagane";
    } else {
        $check = $conn->prepare("SELECT user_id FROM uzytkownicy WHERE login = ?");
        $check->bind_param("s", $login);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Ten login jest już zajęty";
        } else {
            $hash = password_hash($haslo, PASSWORD_DEFAULT);
            $rola_id = 2; 

            $stmt = $conn->prepare("
                INSERT INTO uzytkownicy 
                (login, haslo, imie, nazwisko, email, rola_id, numer_telefonu) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param("sssssis", $login, $hash, $imie, $nazw, $email, $rola_id, $tel);

            if ($stmt->execute()) {
                $success = "Konto utworzone!";
            } else {
                $error = "Błąd zapisu do bazy danych";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rejestracja</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f9;
            display: flex;
            justify-content: center;
            align-items: center; /* Wyśrodkowanie w pionie */
            height: 100vh;
            margin: 0;
        }
        .box {
            width: 300px; /* Zmniejszona szerokość */
            background: white;
            border: 1px solid #ddd;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center; /* Środkowanie tekstu wewnątrz */
        }
        h2 { margin-top: 0; color: #333; }
        form {
            display: flex;
            flex-direction: column;
            align-items: center; /* Środkowanie inputów */
        }
        input {
            width: 80%; /* Krótsze pola tekstowe */
            padding: 10px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
        }
        input:focus { border-color: #007bff; }
        button {
            width: 88%; /* Dopasowanie do szerokości inputów */
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        button:hover { background: #0056b3; }
        .error { color: #d9534f; font-size: 14px; margin-top: 10px; }
        .success { color: #28a745; font-size: 14px; margin-top: 10px; }
        .login-link {
            margin-top: 20px;
            display: block;
            font-size: 14px;
            color: #666;
            text-decoration: none;
        }
        .login-link:hover { text-decoration: underline; color: #007bff; }
    </style>
</head>
<body>

<div class="box">
    <h2>Rejestracja</h2>

    <form method="POST">
        <input type="text" name="login" placeholder="Login" required>
        <input type="password" name="haslo" placeholder="Hasło" required>
        <input type="text" name="imie" placeholder="Imię">
        <input type="text" name="nazwisko" placeholder="Nazwisko">
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="numer_telefonu" placeholder="Numer telefonu">

        <button type="submit">Zarejestruj się</button>
    </form>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <a href="login.php" class="login-link">Masz już konto? Zaloguj się</a>
</div>

</body>
</html>