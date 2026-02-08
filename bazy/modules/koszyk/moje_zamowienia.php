<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 2) { header("Location: ../../index.php"); exit; }

$user_id = $_SESSION['user_id'];

// Pobieramy zamówienia przypisane do zalogowanego klienta
$sql = "SELECT z.zamowienia_id, z.data_zamowienia, z.kwota, z.STATUS, 
               ko.metoda_dostawy, ko.adres_dostawy
        FROM zamowienia z
        JOIN koszyk_online ko ON z.koszyk_id = ko.koszyk_id
        WHERE z.user_id = ?
        ORDER BY z.data_zamowienia DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Moje Zamówienia</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .status-ready { color: #2b8a3e; font-weight: bold; background: #ebfbee; padding: 5px 10px; border-radius: 4px; }
        .status-new { color: #d9480f; font-weight: bold; background: #fff4e6; padding: 5px 10px; border-radius: 4px; }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <h1>🛍️ Twoje zamówienia</h1>
        <table class="stock-table">
            <thead>
                <tr>
                    <th>Nr zamówienia</th>
                    <th>Data</th>
                    <th>Kwota</th>
                    <th>Metoda</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $row['zamowienia_id']; ?></td>
                    <td><?php echo date('d.m.Y H:i', strtotime($row['data_zamowienia'])); ?></td>
                    <td><?php echo number_format($row['kwota'], 2, ',', ' '); ?> zł</td>
                    <td><?php echo ($row['metoda_dostawy'] == 'wysylka') ? ' Wysyłka' : ' Odbiór osobisty'; ?></td>
                    <td>
                        <?php 
                        if ($row['STATUS'] == 'Zrealizowane') {
                            if ($row['metoda_dostawy'] == 'wysylka') {
                                echo '<span class="status-ready"> Wysłane</span>';
                            } else {
                                echo '<span class="status-ready"> Gotowe do odbioru</span>';
                            }
                        } elseif ($row['STATUS'] == 'Nowe') {
                            echo '<span class="status-new"> Oczekuje na spakowanie</span>';
                        } else {
                            echo '<span class="status-new"> ' . htmlspecialchars($row['STATUS']) . '</span>';
                        }
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>