<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Tylko Kierownik (1) może dodawać personel
if ($_SESSION['rola_id'] != 1) {
    header("Location: lista.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']);
    $haslo = $_POST['haslo'];
    $imie = trim($_POST['imie']);
    $nazwisko = trim($_POST['nazwisko']);
    $email = trim($_POST['email']);
    $rola = (int)$_POST['rola_id'];

    // 1. Sprawdzenie czy login już istnieje
    $check = $conn->prepare("SELECT user_id FROM uzytkownicy WHERE login = ?");
    $check->bind_param("s", $login);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $error = "Ten login jest już zajęty!";
    } else {
        // 2. Zahaszowanie hasła
        $hashed_password = password_hash($haslo, PASSWORD_DEFAULT);

        // 3. Wstawienie do bazy
        $stmt = $conn->prepare("INSERT INTO uzytkownicy (login, haslo, imie, nazwisko, email, rola_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $login, $hashed_password, $imie, $nazwisko, $email, $rola);

        if ($stmt->execute()) {
            // 4. Dziennik aktywności
            $log_opis = "Dodano nowego pracownika: $imie $nazwisko (Login: $login)";
            $log = $conn->prepare("INSERT INTO dziennik_aktywnosci (user_id, typ_akcji, opis) VALUES (?, 'Zarządzanie personelem', ?)");
            $log->bind_param("is", $_SESSION['user_id'], $log_opis);
            $log->execute();

            $success = "Pracownik został pomyślnie dodany!";
        } else {
            $error = "Błąd zapisu w bazie danych.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj pracownika</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #495057; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #dee2e6; border-radius: 6px; box-sizing: border-box; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .alert-error { background: #fff5f5; color: #c92a2a; border: 1px solid #ffc9c9; }
        .alert-success { background: #ebfbee; color: #2b8a3e; border: 1px solid #d3f9d8; }
    </style>
</head>
<body>

<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <div style="margin-bottom: 20px;">
            <a href="lista.php" style="text-decoration: none; color: #228be6;">← Powrót do listy</a>
        </div>

        <div class="form-card">
            <h2>➕ Nowy Pracownik</h2>
            
            <?php if($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>
            <?php if($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Imię</label>
                    <input type="text" name="imie" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Nazwisko</label>
                    <input type="text" name="nazwisko" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
                <div class="form-group">
                    <label>Login (do logowania)</label>
                    <input type="text" name="login" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Hasło tymczasowe</label>
                    <input type="password" name="haslo" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Rola / Stanowisko</label>
                    <select name="rola_id" class="form-control" required>
                        <option value="3">Pracownik</option>
                        <option value="1">Kierownik</option>
                    </select>
                    <small style="color: #868e96;">Klienci (rola 2) nie mogą być dodawani tym formularzem.</small>
                </div>

                <button type="submit" class="btn-akcja btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">
                    Zatwierdź i utwórz konto
                </button>
            </form>
        </div>
    </main>
</div>

</body>
</html>