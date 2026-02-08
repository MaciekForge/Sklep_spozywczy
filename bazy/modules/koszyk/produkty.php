<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Tylko Klient ma dostęp
if ($_SESSION['rola_id'] != 2) {
    header("Location: ../../index.php");
    exit;
}

$search = $_GET['search'] ?? '';

// Pobieramy tylko produkty, które są na stanie (ilość > 0)
$sql = "SELECT * FROM produkty WHERE dostepna_ilosc > 0";
if ($search) {
    $sql .= " AND (nazwa LIKE ? OR opis LIKE ?)";
}
$sql .= " ORDER BY nazwa ASC";

$stmt = $conn->prepare($sql);
if ($search) {
    $st = "%$search%";
    $stmt->bind_param("ss", $st, $st);
}
$stmt->execute();
$produkty = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Katalog Produktów</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .grid-sklep { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }
        .karta-produktu { 
            background: white; padding: 20px; border-radius: 12px; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #eee;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .cena { font-size: 1.4rem; font-weight: bold; color: #228be6; margin: 10px 0; }
        .stan { font-size: 0.85rem; color: #868e96; margin-bottom: 15px; }
        .input-qty { width: 50px; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .btn-koszyk { 
            background: #40c057; color: white; border: none; padding: 10px; 
            border-radius: 6px; cursor: pointer; font-weight: 600; width: 100%;
        }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1>🛍️ Katalog Produktów</h1>
            <form method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Szukaj..." value="<?php echo htmlspecialchars($search); ?>" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;">
                <button type="submit" class="btn-akcja btn-primary">Szukaj</button>
            </form>
        </div>

        <?php if(isset($_GET['ok'])): ?>
            <div style="background: #ebfbee; color: #2b8a3e; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                ✅ Dodano do koszyka!
            </div>
        <?php endif; ?>

        <div class="grid-sklep">
            <?php while($p = $produkty->fetch_assoc()): ?>
                <div class="karta-produktu">
                    <div>
                        <h3 style="margin:0;"><?php echo htmlspecialchars($p['nazwa']); ?></h3>
                        <p style="color: #666; font-size: 0.9rem;"><?php echo htmlspecialchars($p['opis']); ?></p>
                    </div>
                    
                    <div>
                        <div class="cena"><?php echo number_format($p['cena'], 2, ',', ' '); ?> zł</div>
                        <div class="stan">Dostępne: <strong><?php echo $p['dostepna_ilosc']; ?></strong> szt.</div>
                        
                        <form action="dodaj.php" method="POST" style="display: flex; gap: 10px; align-items: center;">
                            <input type="hidden" name="produkt_id" value="<?php echo $p['produkt_id']; ?>">
                            <input type="number" name="ilosc" value="1" min="1" max="<?php echo $p['dostepna_ilosc']; ?>" class="input-qty">
                            <button type="submit" class="btn-koszyk">Dodaj +</button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</div>
</body>
</html>