<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Blokada dostępu - tylko dla Kierownika
if ($_SESSION['rola_id'] != 1) {
    header("Location: ../../index.php");
    exit;
}

// Pobieramy TYLKO pracowników i kierowników (rola 1 i 3)
// Wykluczamy rolę 2 (Klient) za pomocą klauzuli WHERE
$sql = "SELECT u.*, r.nazwa AS rola_nazwa 
        FROM uzytkownicy u 
        LEFT JOIN role r ON u.rola_id = r.rola_id 
        WHERE u.rola_id IN (1, 3)
        ORDER BY u.rola_id ASC, u.nazwisko ASC";

$pracownicy = $conn->query($sql);

if (!$pracownicy) {
    die("Błąd SQL: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zarządzanie Pracownikami</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .user-table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        .user-table th, .user-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .role-badge { padding: 4px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: bold; }
        
        /* Kolory dla ról zgodnie z nowym podziałem */
        .role-1 { background: #fff0f6; color: #d6336c; } /* Kierownik */
        .role-3 { background: #e7f5ff; color: #1c7ed6; } /* Pracownik */
        
        .btn-add { background: #40c057; color: white; text-decoration: none; padding: 10px 20px; border-radius: 6px; font-weight: bold; float: right; }
        .btn-edit { color: #228be6; text-decoration: none; font-weight: bold; }
        .btn-delete { color: #fa5252; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <div style="margin-bottom: 30px; overflow: hidden;">
            <h1 style="float: left;"> Zarządzanie Personelem</h1>
            <a href="dodaj.php" class="btn-add">+ DODAJ PRACOWNIKA</a>
        </div>

        <table class="user-table">
            <thead>
                <tr>
                    <th>Imię i Nazwisko</th>
                    <th>Login</th>
                    <th>Email</th>
                    <th>Stanowisko</th>
                    <th>Akcje</th>
                </tr>
            </thead>
            <tbody>
                <?php while($u = $pracownicy->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($u['imie'] . " " . $u['nazwisko']); ?></strong></td>
                    <td><?php echo htmlspecialchars($u['login']); ?></td>
                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                    <td>
                        <span class="role-badge role-<?php echo $u['rola_id']; ?>">
                            <?php echo htmlspecialchars($u['rola_nazwa'] ?? 'Brak roli'); ?>
                        </span>
                    </td>
                    <td>
                        <a href="edytuj.php?id=<?php echo $u['user_id']; ?>" class="btn-edit">Edytuj</a>
                        <span style="color: #dee2e6;"> | </span>
                        <?php if($u['user_id'] != $_SESSION['user_id']): ?>
                            <a href="usun.php?id=<?php echo $u['user_id']; ?>" 
                               class="btn-delete"
                               onclick="return confirm('Czy na pewno chcesz usunąć tego pracownika?')">Usuń</a>
                        <?php else: ?>
                            <small style="color: #adb5bd;">(Ty)</small>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                
                <?php if($pracownicy->num_rows == 0): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px; color: #adb5bd;">Brak personelu do wyświetlenia.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>