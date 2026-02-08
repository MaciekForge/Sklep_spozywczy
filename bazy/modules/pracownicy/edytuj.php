<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 1) { header("Location: lista.php"); exit; }

$id = (int)$_GET['id'];
$success = "";
$error = "";

// Pobieranie aktualnych danych pracownika
$res = $conn->prepare("SELECT * FROM uzytkownicy WHERE user_id = ?");
$res->bind_param("i", $id);
$res->execute();
$u = $res->get_result()->fetch_assoc();

if (!$u) { die("Nie znaleziono pracownika."); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imie = $_POST['imie'];
    $nazwisko = $_POST['nazwisko'];
    $email = $_POST['email'];
    $login = $_POST['login'];
    $rola = (int)$_POST['rola_id'];
    $nowe_haslo = $_POST['haslo'];

    // Podstawowa aktualizacja
    $sql = "UPDATE uzytkownicy SET imie=?, nazwisko=?, email=?, login=?, rola_id=? WHERE user_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssii", $imie, $nazwisko, $email, $login, $rola, $id);
    
    if ($stmt->execute()) {
        // Jeśli wpisano nowe hasło - zaktualizuj je oddzielnie (zahaszowane)
        if (!empty($nowe_haslo)) {
            $h_pass = password_hash($nowe_haslo, PASSWORD_DEFAULT);
            $upd_p = $conn->prepare("UPDATE uzytkownicy SET haslo = ? WHERE user_id = ?");
            $upd_p->bind_param("si", $h_pass, $id);
            $upd_p->execute();
        }
        $success = "Dane zostały zaktualizowane.";
        // Odśwież dane do formularza
        header("Refresh: 1");
    } else {
        $error = "Błąd podczas zapisu.";
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Edytuj Pracownika</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <div style="max-width: 500px; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin: auto;">
            <h2>Edycja: <?php echo htmlspecialchars($u['imie'] . " " . $u['nazwisko']); ?></h2>
            
            <?php if($success): ?> <div style="color: green; margin-bottom: 15px;">✅ <?php echo $success; ?></div> <?php endif; ?>

            <form method="POST">
                <label>Imię i Nazwisko</label>
                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <input type="text" name="imie" value="<?php echo $u['imie']; ?>" style="flex:1; padding: 10px;">
                    <input type="text" name="nazwisko" value="<?php echo $u['nazwisko']; ?>" style="flex:1; padding: 10px;">
                </div>

                <label>Email</label>
                <input type="email" name="email" value="<?php echo $u['email']; ?>" style="width:100%; padding: 10px; margin-bottom: 15px;">

                <label>Login</label>
                <input type="text" name="login" value="<?php echo $u['login']; ?>" style="width:100%; padding: 10px; margin-bottom: 15px;">

                <label>Zmień hasło (zostaw puste, by nie zmieniać)</label>
                <input type="password" name="haslo" placeholder="Wpisz nowe hasło..." style="width:100%; padding: 10px; margin-bottom: 15px;">

                <label>Rola</label>
                <select name="rola_id" style="width:100%; padding: 10px; margin-bottom: 20px;">
                    <option value="3" <?php if($u['rola_id'] == 3) echo 'selected'; ?>>Pracownik</option>
                    <option value="1" <?php if($u['rola_id'] == 1) echo 'selected'; ?>>Kierownik</option>
                </select>

                <button type="submit" class="btn-akcja btn-primary" style="width: 100%;">ZAPISZ ZMIANY</button>
                <a href="lista.php" style="display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none;">Anuluj</a>
            </form>
        </div>
    </main>
</div>
</body>
</html>