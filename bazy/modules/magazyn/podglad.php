<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Sprawdzenie uprawnień (Pracownik = 3, Kierownik = 1)
$rola_id = $_SESSION['rola_id'] ?? 0;
if ($rola_id != 1 && $rola_id != 3) {
    header("Location: ../../index.php");
    exit;
}

// Obsługa wyszukiwania i filtrów
$search = $_GET['search'] ?? '';
$filter_low = isset($_GET['low_stock']); 

// Budowanie zapytania SQL zgodnie z Twoją strukturą (produkty)
$sql = "SELECT * FROM produkty WHERE (nazwa LIKE ? OR kod_kreskowy LIKE ?)";
if ($filter_low) {
    $sql .= " AND dostepna_ilosc <= reorder_threshold";
}
$sql .= " ORDER BY nazwa ASC";

$stmt = $conn->prepare($sql);
$searchTerm = "%$search%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$produkty = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Podgląd Magazynu</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .filter-bar { 
            background: white; 
            padding: 20px; 
            border-radius: 12px; 
            margin-bottom: 25px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
        }
        .search-group { display: flex; gap: 10px; align-items: center; }
        .input-search { padding: 10px; border: 1px solid #ced4da; border-radius: 6px; width: 250px; }
        
        .action-group { display: flex; gap: 10px; }
        .btn-action { 
            padding: 10px 18px; 
            border-radius: 6px; 
            text-decoration: none; 
            font-weight: 600; 
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            transition: 0.2s;
        }
        .btn-inwentaryzacja { background: #6741d9; color: white; }
        .btn-inwentaryzacja:hover { background: #5f3dc4; }
        .btn-zamowienie { background: #f08c00; color: white; }
        
        .stock-table { 
            width: 100%; 
            border-collapse: collapse; 
            background: white; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }
        .stock-table th { background: #f8f9fa; padding: 15px; text-align: left; color: #495057; border-bottom: 2px solid #dee2e6; }
        .stock-table td { padding: 15px; border-bottom: 1px solid #f1f3f5; }
        
        .status-badge { 
            padding: 4px 10px; 
            border-radius: 20px; 
            font-size: 0.8rem; 
            font-weight: bold; 
        }
        .status-ok { background: #ebfbee; color: #2b8a3e; }
        .status-low { background: #fff5f5; color: #c92a2a; border: 1px solid #ffc9c9; }
        
        .alert-row { background-color: #fffaf0; }
        .btn-edit { color: #228be6; text-decoration: none; font-weight: 500; }
    </style>
</head>
<body>

<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px; box-sizing: border-box;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1> Podgląd Magazynu</h1>
            <span style="color: #868e96;">Liczba produktów: <strong><?php echo $produkty->num_rows; ?></strong></span>
        </div>

        <div class="filter-bar">
            <form method="GET" class="search-group">
                <input type="text" name="search" class="input-search" placeholder="Nazwa lub kod kreskowy..." value="<?php echo htmlspecialchars($search); ?>">
                <label style="cursor: pointer; font-size: 0.9rem; color: #495057;">
                    <input type="checkbox" name="low_stock" <?php echo $filter_low ? 'checked' : ''; ?> onchange="this.form.submit()"> 
                    Pokaż tylko braki
                </label>
                <button type="submit" class="btn-akcja btn-primary" style="padding: 10px 20px;">Filtruj</button>
                <?php if($search || $filter_low): ?>
                    <a href="podglad.php" style="font-size: 0.85rem; color: #adb5bd;">Wyczyść filtry</a>
                <?php endif; ?>
            </form>

        <div class="action-group">
        <?php if($rola_id == 1): ?>
        <a href="dodaj_nowy.php" class="btn-action" style="background: #2b8a3e; color: white;">
             DODAJ PRODUKT
        </a>
    <?php endif; ?>   
        <?php if($rola_id == 1 || $rola_id == 3): ?>
                <a href="inwentaryzacja.php" class="btn-action btn-inwentaryzacja">
                     INWENTARYZUJ
                </a>
            <?php endif; ?>

            <?php if($rola_id == 1): ?>
                <a href="zamowienia.php" class="btn-action btn-zamowienie">
                         ZAMÓW TOWAR
                </a>
            <?php endif; ?>
        </div>
        </div>

        <table class="stock-table">
            <thead>
                <tr>
                    <th>Kod kreskowy</th>
                    <th>Nazwa produktu</th>
                    <th>Cena</th>
                    <th>Ilość</th>
                    <th>Próg (Alert)</th>
                    <th>Data ważności</th>
                    <?php if($rola_id == 1): ?><th>Opcje</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php while($p = $produkty->fetch_assoc()): 
                    $is_low = ($p['dostepna_ilosc'] <= $p['reorder_threshold']);
                ?>
                <tr class="<?php echo $is_low ? 'alert-row' : ''; ?>">
                    <td style="font-family: monospace; color: #495057;"><?php echo $p['kod_kreskowy']; ?></td>
                    <td><strong><?php echo htmlspecialchars($p['nazwa']); ?></strong></td>
                    <td><?php echo number_format($p['cena'], 2, ',', ' '); ?> zł</td>
                    <td>
                        <span class="status-badge <?php echo $is_low ? 'status-low' : 'status-ok'; ?>">
                            <?php echo $p['dostepna_ilosc']; ?> szt.
                        </span>
                    </td>
                    <td style="color: #adb5bd;"><?php echo $p['reorder_threshold']; ?></td>
                    <td>
                        <?php 
                            $dw = $p['data_waznosci'];
                            echo ($dw && $dw != '0000-00-00') ? $dw : '<span style="color:#dee2e6;">---</span>'; 
                        ?>
                    </td>
                    <?php if($rola_id == 1): ?>
                    <td>
                        <a href="modyfikuj.php?id=<?php echo $p['produkt_id']; ?>" class="btn-edit">Edytuj</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
                
                <?php if($produkty->num_rows == 0): ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 50px; color: #adb5bd;">
                        Nie znaleziono produktów spełniających kryteria.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

</body>
</html>