<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

$id = (int)$_GET['id'];

// Pobieramy produkty z koszyka powiązanego z tym zamówieniem
$sql = "SELECT p.nazwa, pwk.ilosc, p.cena, ko.adres_dostawy, ko.metoda_dostawy
        FROM zamowienia z
        JOIN koszyk_online ko ON z.koszyk_id = ko.koszyk_id
        JOIN produkty_w_koszyku pwk ON ko.koszyk_id = pwk.koszyk_id
        JOIN produkty p ON pwk.produkt_id = p.produkt_id
        WHERE z.zamowienia_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$items = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <h2>Pakowanie zamówienia #<?php echo $id; ?></h2>

        <table class="stock-table">
            <thead>
                <tr><th>Produkt</th><th>Ilość</th></tr>
            </thead>
            <tbody>
                <?php while($row = $items->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['nazwa']; ?></td>
                    <td><strong><?php echo $row['ilosc']; ?> szt.</strong></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <form action="gotowe.php" method="POST" style="margin-top: 20px;">
            <input type="hidden" name="zamowienie_id" value="<?php echo $id; ?>">
            <button type="submit" style="background: #40c057; color: white; padding: 15px; border: none; cursor: pointer; border-radius: 5px;">
                ✅ Produkty spakowane - Oznacz jako GOTOWE
            </button>
        </form>
    </main>
</div>
</body>
</html>