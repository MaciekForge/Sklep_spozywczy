<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

$zamowienie_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($zamowienie_id === 0) {
    header("Location: ../../index.php");
    exit;
}

// KLUCZOWA ZMIANA: Pobieramy 'kwota' z tabeli 'zamowienia', a nie z koszyka
$sql = "SELECT z.zamowienia_id, z.kwota, ko.metoda_dostawy, ko.adres_dostawy 
        FROM zamowienia z 
        LEFT JOIN koszyk_online ko ON z.koszyk_id = ko.koszyk_id 
        WHERE z.zamowienia_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $zamowienie_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

// Jeśli nadal byłoby 0, upewnij się, że w tabeli 'zamowienia' masz kolumnę 'kwota'
if (!$order) {
    die("Błąd: Nie odnaleziono zamówienia w bazie.");
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zamówienie złożone!</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .success-container {
            max-width: 700px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
        }
        .check-icon {
            width: 80px;
            height: 80px;
            background: #40c057;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin: 0 auto 20px;
        }
        .order-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 25px 0;
            text-align: left;
        }
        .instruction-box {
            border-left: 4px solid #228be6;
            background: #e7f5ff;
            padding: 15px;
            margin-top: 20px;
            text-align: left;
        }
        .btn-home {
            display: inline-block;
            background: #228be6;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-home:hover { background: #1c7ed6; }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>

<div class="success-container">
    <div class="check-icon">✓</div>
    <h1>Dziękujemy za zamówienie!</h1>
    <p style="font-size: 1.1rem; color: #666;">Twoje zamówienie <strong>#<?php echo $order['zamowienia_id']; ?></strong> zostało przekazane do realizacji.</p>

    <div class="order-details">
        <p><strong>Kwota do zapłaty:</strong> <?php echo number_format($order['kwota'], 2, ',', ' '); ?> zł</p>
        <p><strong>Metoda dostawy:</strong> <?php echo ($order['metoda_dostawy'] === 'wysylka') ? '🚚 Przesyłka kurierska' : '🏠 Odbiór osobisty w sklepie'; ?></p>
        <?php if($order['metoda_dostawy'] === 'wysylka'): ?>
            <p><strong>Adres wysyłki:</strong> <?php echo nl2br(htmlspecialchars($order['adres_dostawy'])); ?></p>
        <?php endif; ?>
    </div>

    <div class="instruction-box">
        <?php if($order['metoda_dostawy'] === 'wysylka'): ?>
            <h3>🚀 Co teraz?</h3>
            <p>Płatność BLIK została zaakceptowana. Przystępujemy do pakowania Twojej paczki. Otrzymasz powiadomienie, gdy kurier ją odbierze.</p>
        <?php else: ?>
            <h3>📍 Co teraz?</h3>
            <p>Twoje produkty zostały zarezerwowane. Zapraszamy do odbioru w naszym punkcie stacjonarnym w godzinach otwarcia. Płatność uregulujesz na miejscu (gotówka/karta).</p>
        <?php endif; ?>
    </div>

    <div style="margin-top: 30px;">
        <a href="../../index.php" class="btn-home">Wróć do sklepu</a>
    </div>
</div>

</body>
</html>