<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 2) { header("Location: ../../index.php"); exit; }

$user_id = $_SESSION['user_id'];

$sql = "SELECT p.nazwa, p.cena, pwk.ilosc, pwk.produkt_id, p.dostepna_ilosc, (p.cena * pwk.ilosc) as suma_czesciowa 
        FROM produkty_w_koszyku pwk
        JOIN produkty p ON pwk.produkt_id = p.produkt_id
        JOIN koszyk_online ko ON pwk.koszyk_id = ko.koszyk_id
        WHERE ko.user_id = ? AND ko.status = 'Aktywny'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$items = $stmt->get_result();
$suma_calkowita = 0;
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Twój Koszyk</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .cart-container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .cart-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .cart-table th, .cart-table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
        .qty-wrapper { display: flex; align-items: center; gap: 5px; justify-content: flex-start; }
        .btn-qty { width: 30px; height: 30px; border: 1px solid #ccc; background: #f8f9fa; cursor: pointer; border-radius: 4px; }
        .qty-input { width: 45px; text-align: center; border: 1px solid #ddd; padding: 5px; border-radius: 4px; }
        .summary-row { font-size: 1.2rem; background: #fdfdfd; }
        .btn-checkout { 
            background: #28a745; color: white; padding: 15px 25px; 
            text-decoration: none; border-radius: 5px; font-weight: bold;
            display: inline-block; float: right; margin-top: 10px;
        }
        .btn-checkout:hover { background: #218838; }
        .clearfix::after { content: ""; clear: both; display: table; }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <div class="cart-container clearfix">
            <h1>🛒 Twój Koszyk</h1>

            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produkt</th>
                        <th>Cena</th>
                        <th>Ilość</th>
                        <th>Wartość</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($items->num_rows > 0): ?>
                        <?php while($row = $items->fetch_assoc()): 
                            $suma_calkowita += $row['suma_czesciowa'];
                        ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($row['nazwa']); ?></strong></td>
                            <td><?php echo number_format($row['cena'], 2, ',', ' '); ?> zł</td>
                            <td>
                                <div class="qty-wrapper">
                                    <button class="btn-qty" onclick="changeQty(<?php echo $row['produkt_id']; ?>, -1)">-</button>
                                    <input type="number" id="qty-<?php echo $row['produkt_id']; ?>" 
                                           value="<?php echo $row['ilosc']; ?>" min="1" 
                                           max="<?php echo $row['dostepna_ilosc']; ?>" class="qty-input"
                                           onchange="updateQty(<?php echo $row['produkt_id']; ?>, this.value)">
                                    <button class="btn-qty" onclick="changeQty(<?php echo $row['produkt_id']; ?>, 1)">+</button>
                                </div>
                            </td>
                            <td><strong><?php echo number_format($row['suma_czesciowa'], 2, ',', ' '); ?> zł</strong></td>
                            <td><a href="usun.php?id=<?php echo $row['produkt_id']; ?>" style="color: #dc3545; text-decoration: none;">Usuń</a></td>
                        </tr>
                        <?php endwhile; ?>
                        <tr class="summary-row">
                            <td colspan="3" style="text-align: right;"><strong>Suma do zapłaty:</strong></td>
                            <td colspan="2"><strong><?php echo number_format($suma_calkowita, 2, ',', ' '); ?> zł</strong></td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center; padding: 40px;">Twój koszyk jest pusty.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if ($suma_calkowita > 0): ?>
                <a href="podsumowanie.php" class="btn-checkout">Przejdź do podsumowania →</a>
            <?php endif; ?>
        </div>
    </main>
</div>

<script>
function changeQty(productId, delta) {
    const input = document.getElementById('qty-' + productId);
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > parseInt(input.max)) val = input.max;
    input.value = val;
    updateQty(productId, val);
}

function updateQty(productId, quantity) {
    const formData = new URLSearchParams();
    formData.append('produkt_id', productId);
    formData.append('nowa_ilosc', quantity);

    fetch('aktualizuj.php', {
        method: 'POST',
        body: formData
    }).then(() => location.reload());
}
</script>
</body>
</html>