<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

$id = isset($_POST['zamowienie_id']) ? (int)$_POST['zamowienie_id'] : 0;

if ($id <= 0) {
    header("Location: lista.php?msg=error_id");
    exit;
}

// Pobieramy produkty i dane płatności z bazy
$sql = "SELECT z.zamowienia_id, z.kwota, 
               p.nazwa, pwk.ilosc, p.cena, 
               ko.metoda_platnosci, ko.metoda_dostawy
        FROM zamowienia z
        JOIN koszyk_online ko ON z.koszyk_id = ko.koszyk_id
        JOIN produkty_w_koszyku pwk ON ko.koszyk_id = pwk.koszyk_id
        JOIN produkty p ON pwk.produkt_id = p.produkt_id
        WHERE z.zamowienia_id = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) { die("Błąd bazy: " . $conn->error); }

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$items = $result->fetch_all(MYSQLI_ASSOC);

if (empty($items)) { die("Zamówienie jest puste lub nie istnieje."); }

$info = $items[0];
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Kasa Sklepowa - Zamówienie #<?php echo $id; ?></title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .kasa-container { background: #fff; border: 2px solid #333; padding: 20px; max-width: 800px; margin: 0 auto; font-family: 'Courier New', Courier, monospace; }
        .receipt-header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 20px; }
        .payment-status { background: #fdf2f2; border: 1px solid #f03e3e; padding: 15px; margin-bottom: 20px; text-align: center; }
        .payment-status.paid { background: #ebfbee; border-color: #37b24d; }
        .total-box { font-size: 2rem; font-weight: bold; text-align: right; margin-top: 20px; border-top: 2px solid #000; padding-top: 10px; }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        
        <div class="kasa-container">
            <div class="receipt-header">
                <h1>Paragon fiskalny</h1>
                <p>Obsługa zamówienia internetowego #<?php echo $id; ?></p>
            </div>

            <div class="payment-status <?php echo ($info['metoda_platnosci'] != 'gotowka') ? 'paid' : ''; ?>">
                <?php if($info['metoda_platnosci'] === 'gotowka'): ?>
                    <h2 style="color: #c92a2a; margin: 0;">Kwota: <?php echo number_format($info['kwota'], 2, ',', ' '); ?> zł</h2>
                <?php else: ?>
                    <h2 style="color: #2b8a3e; margin: 0;">✅ OPŁACONE Z GÓRY (<?php echo strtoupper($info['metoda_platnosci']); ?>)</h2>
                <?php endif; ?>
            </div>

            <h3>Lista pozycji:</h3>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 1px solid #000;">
                        <th style="text-align: left;">Produkt</th>
                        <th style="text-align: center;">Ilość</th>
                        <th style="text-align: right;">Cena</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($items as $item): ?>
                    <tr>
                        <td style="padding: 10px 0;"><?php echo htmlspecialchars($item['nazwa']); ?></td>
                        <td style="text-align: center;"><?php echo $item['ilosc']; ?> x <?php echo number_format($item['cena'], 2, ',', ' '); ?></td>
                        <td style="text-align: right;"><?php echo number_format($item['cena'] * $item['ilosc'], 2, ',', ' '); ?> zł</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-box">
                SUMA: <?php echo number_format($info['kwota'], 2, ',', ' '); ?> zł
            </div>

            <div style="margin-top: 40px; display: flex; gap: 10px;">
                <form action="zakoncz_transakcje.php" method="POST" style="flex: 1;">
                    <input type="hidden" name="zamowienie_id" value="<?php echo $id; ?>">
                    <button type="submit" style="width: 100%; background: #228be6; color: white; padding: 20px; border: none; border-radius: 5px; font-weight: bold; font-size: 1.2rem; cursor: pointer;">
                        Fiskalizuj
                    </button>
                </form>
                <a href="lista.php" style="padding: 20px; background: #e9ecef; text-decoration: none; color: #495057; border-radius: 5px;">Powrót</a>
            </div>
        </div>

    </main>
</div>
</body>
</html>