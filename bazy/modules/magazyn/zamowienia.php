<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 1) { header("Location: podglad.php"); exit; }

if (!isset($_SESSION['lista_zamowien'])) { $_SESSION['lista_zamowien'] = []; }

$search = $_GET['search'] ?? '';

// --- LOGIKA DODAWANIA DO LISTY ---
if (isset($_POST['dodaj_do_listy'])) {
    $pid = (int)$_POST['produkt_id'];
    $_SESSION['lista_zamowien'][$pid] = [
        'nazwa' => $_POST['nazwa_produktu'], 
        'ilosc' => (int)$_POST['ile_zamowic']
    ];
}

// --- LOGIKA USUWANIA Z LISTY ---
if (isset($_GET['usun'])) {
    unset($_SESSION['lista_zamowien'][(int)$_GET['usun']]);
    header("Location: zamowienia.php?search=".urlencode($search)); 
    exit;
}

// --- NOWOŚĆ: LOGIKA FINALIZACJI ZAMÓWIENIA (DOSTAWA) ---
if (isset($_POST['finalizuj_zamowienie'])) {
    if (!empty($_SESSION['lista_zamowien'])) {
        $conn->begin_transaction();
        try {
            foreach ($_SESSION['lista_zamowien'] as $id => $it) {
                $ilosc = (int)$it['ilosc'];
                $pid = (int)$id;
                
                // Zwiększamy stan magazynowy o zamówioną ilość
                $sql = "UPDATE produkty SET dostepna_ilosc = dostepna_ilosc + ? WHERE produkt_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ii", $ilosc, $pid);
                $stmt->execute();
            }
            
            $conn->commit();
            unset($_SESSION['lista_zamowien']); // Czyścimy listę po sukcesie
            $komunikat = "Pomyślnie uzupełniono stany magazynowe!";
        } catch (Exception $e) {
            $conn->rollback();
            $komunikat = "Błąd: " . $e->getMessage();
        }
    }
}

// Pobieranie danych do tabel
$sql_braki = "SELECT * FROM produkty WHERE dostepna_ilosc <= reorder_threshold ORDER BY nazwa ASC";
$res_braki = $conn->query($sql_braki);

$sql_wszystkie = "SELECT * FROM produkty WHERE (nazwa LIKE ? OR kod_kreskowy LIKE ?) ORDER BY nazwa ASC";
$st = $conn->prepare($sql_wszystkie);
$lS = "%$search%";
$st->bind_param("ss", $lS, $lS);
$st->execute();
$res_wszystkie = $st->get_result();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zamówienia Magazynowe</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .layout-3-col { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; align-items: start; }
        .card { background: white; padding: 15px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); min-height: 400px; }
        .scroll-box { max-height: 500px; overflow-y: auto; }
        .item-row { border-bottom: 1px solid #eee; padding: 10px 0; font-size: 0.9rem; }
        .alert-box { background: #fff5f5; border: 1px solid #ffc9c9; padding: 10px; border-radius: 5px; margin-bottom: 5px; }
        .btn-sm { padding: 4px 8px; font-size: 0.8rem; }
        .success-msg { background: #d3f9d8; color: #2b8a3e; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 30px;">
        <h1 style="margin-bottom: 20px;">🛒 Panel Zamówień Magazynowych (Dostawy)</h1>

        <?php if(isset($komunikat)): ?>
            <div class="success-msg"><?php echo $komunikat; ?></div>
        <?php endif; ?>

        <div class="layout-3-col">
            <div class="card" style="border-top: 5px solid #fa5252;">
                <h3 style="color: #c92a2a;">Produkty poniżej progu</h3>
                <div class="scroll-box">
                    <?php while($b = $res_braki->fetch_assoc()): ?>
                        <div class="alert-box">
                            <strong><?php echo htmlspecialchars($b['nazwa']); ?></strong><br>
                            <small>Stan: <?php echo $b['dostepna_ilosc']; ?> / Próg: <?php echo $b['reorder_threshold']; ?></small>
                            <form method="POST" style="margin-top: 5px; display: flex; gap: 5px;">
                                <input type="hidden" name="produkt_id" value="<?php echo $b['produkt_id']; ?>">
                                <input type="hidden" name="nazwa_produktu" value="<?php echo htmlspecialchars($b['nazwa']); ?>">
                                <input type="number" name="ile_zamowic" value="<?php echo $b['reorder_threshold'] * 2; ?>" style="width: 50px;">
                                <button type="submit" name="dodaj_do_listy" class="btn-akcja btn-primary btn-sm">Dodaj</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="card" style="border-top: 5px solid #228be6;">
                <h3> Przeszukaj bazę</h3>
                <form method="GET" style="margin-bottom: 10px; display: flex; gap: 5px;">
                    <input type="text" name="search" placeholder="Szukaj..." value="<?php echo htmlspecialchars($search); ?>" style="flex:1; padding: 5px;">
                    <button type="submit" class="btn-akcja btn-primary btn-sm">Wyszukaj</button>
                </form>
                <div class="scroll-box">
                    <?php while($p = $res_wszystkie->fetch_assoc()): ?>
                        <div class="item-row">
                            <span><?php echo htmlspecialchars($p['nazwa']); ?> (<?php echo $p['dostepna_ilosc']; ?> szt.)</span>
                            <form method="POST" style="margin-top: 5px; display: flex; gap: 5px;">
                                <input type="hidden" name="produkt_id" value="<?php echo $p['produkt_id']; ?>">
                                <input type="hidden" name="nazwa_produktu" value="<?php echo htmlspecialchars($p['nazwa']); ?>">
                                <input type="number" name="ile_zamowic" value="10" style="width: 45px;">
                                <button type="submit" name="dodaj_do_listy" class="btn-akcja btn-primary btn-sm">+</button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="card" style="border-top: 5px solid #40c057; background: #f8fff9;">
                <h3> Twoja lista zamówienia</h3>
                <div class="scroll-box">
                    <?php if(!empty($_SESSION['lista_zamowien'])): ?>
                        <?php foreach($_SESSION['lista_zamowien'] as $id => $it): ?>
                            <div class="item-row" style="display: flex; justify-content: space-between;">
                                <span><?php echo $it['nazwa']; ?>: <strong><?php echo $it['ilosc']; ?></strong></span>
                                <a href="zamowienia.php?usun=<?php echo $id; ?>&search=<?php echo $search; ?>" style="color: red; text-decoration: none;">[usuń]</a>
                            </div>
                        <?php endforeach; ?>
                        
                        <form method="POST" style="margin-top: 20px;">
                            <button type="submit" name="finalizuj_zamowienie" class="btn-akcja btn-success" style="width: 100%; padding: 10px; font-weight: bold;">
                                POTWIERDŹ DOSTAWĘ (DODAJ DO STANU)
                            </button>
                        </form>
                    <?php else: ?>
                        <p style="color: #adb5bd; text-align: center;">Lista jest pusta</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>
</body>
</html>