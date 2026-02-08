<?php
session_start();
require_once "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    $login = trim($_POST['login'] ?? '');
    $haslo = trim($_POST['haslo'] ?? '');

$stmt = $conn->prepare("SELECT user_id, login, haslo, rola_id FROM uzytkownicy WHERE login = ? LIMIT 1");
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    if (password_verify($haslo, $user['haslo'])) {
        // Logowanie poprawne - zapisujemy rola_id do sesji!
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['login']   = $user['login'];
        $_SESSION['rola_id'] = $user['rola_id']; // <--- TO JEST KLUCZOWE
        
        session_write_close();
        header("Location: index.php");
        exit;
    } else {
            $error = "Błędne hasło.";
        }
    } else {
        $error = "Nie znaleziono użytkownika o takim loginie.";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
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
        .login-container {
            width: 300px;
            background: white;
            border: 1px solid #ddd;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        h2 { margin-top: 0; color: #333; }
        form {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        label {
            align-self: flex-start;
            margin-left: 10%;
            font-size: 0.9em;
            margin-bottom: 5px;
            color: #555;
        }
        input {
            width: 80%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
        }
        input:focus { border-color: #007bff; }
        button {
            width: 88%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        button:hover { background-color: #0056b3; }
        .error { color: #d9534f; font-size: 0.9em; margin-top: 15px; }
        .register-link {
            margin-top: 20px;
            font-size: 0.85em;
            color: #666;
        }
        .register-link a {
            color: #007bff;
            text-decoration: none;
        }
        .register-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="login-container">
    <form method="POST" action="login.php">
        <h2>Panel Logowania</h2>
        
        <label>Login:</label>
        <input type="text" name="login" required>
        
        <label>Hasło:</label>
        <input type="password" name="haslo" required>
        
        <button type="submit">Zaloguj się</button>
        
        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="register-link">
            Nie masz konta? <a href="register.php">Zarejestruj się</a>
        </div>
    </form>
</div>

</body>
</html>