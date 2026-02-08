<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Tylko Kierownik i Pracownik mogą edytować dane podstawowe
if ($_SESSION['rola_id'] != 1 && $_SESSION['rola_id'] != 3) {
    header("Location: podglad.php");
    exit;
}

$id = (int)$_GET['id'];
$msg = "";

// Pobieranie danych produktu
$res = $conn->prepare("SELECT * FROM produkty WHERE produkt_id = ?");
$res->bind_param("i", $id);
$res->execute();
$p = $res->get_result()->fetch_assoc();

if (!$p) { die("Nie znaleziono produktu."); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nazwa = $_POST['nazwa'];
    $opis = $_POST['opis'];
    $kod = $_POST['kod_kreskowy'];
    $cena = (float)$_POST['cena'];
    $prog = (int)$_POST['reorder_threshold'];

    // ZAPYTANIE: Nie aktualizujemy dostepna_ilosc ani data_waznosci!
    $sql = "UPDATE produkty SET nazwa=?, opis=?, kod_kreskowy=?, cena=?, reorder_threshold=? WHERE produkt_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssdii", $nazwa, $opis, $kod, $cena, $prog, $id);

    if ($stmt->execute()) {
        $msg = "Dane produktu zostały zaktualizowane.";
        // Odśwież dane w formularzu
        header("Refresh: 1");
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Edytuj Produkt</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .edit-container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; color: #495057; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ced4da; border-radius: 6px; box-sizing: border-box; }
        input[readonly] { background-color: #f1f3f5; color: #868e96; cursor: not-allowed; }
        .info-locked { font-size: 0.8rem; color: #adb5bd; margin-top: 2px; }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        
        <div class="edit-container">
            <h2>Edytuj: <?php echo htmlspecialchars($p['nazwa']); ?></h2>
            
            <?php if($msg): ?> <div style="color: green; margin-bottom: 15px;">✅ <?php echo $msg; ?></div> <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Nazwa Produktu</label>
                    <input type="text" name="nazwa" value="<?php echo htmlspecialchars($p['nazwa']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Opis</label>
                    <textarea name="opis" rows="3"><?php echo htmlspecialchars($p['opis']); ?></textarea>
                </div>

                <div style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Kod Kreskowy</label>
                        <input type="text" name="kod_kreskowy" value="<?php echo $p['kod_kreskowy']; ?>">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Cena (zł)</label>
                        <input type="number" step="0.01" name="cena" value="<?php echo $p['cena']; ?>" required>
                    </div>
                </div>

                <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

                <div style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Stan magazynowy (Zablokowane)</label>
                        <input type="text" value="<?php echo $p['dostepna_ilosc']; ?> szt." readonly>
                        <p class="info-locked">Zmiana tylko przez dostawy/sprzedaż</p>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Data ważności (Zablokowane)</label>
                        <input type="text" value="<?php echo $p['data_waznosci']; ?>" readonly>
                        <p class="info-locked">Pole nieedytowalne</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Próg ostrzegawczy (Reorder Threshold)</label>
                    <input type="number" name="reorder_threshold" value="<?php echo $p['reorder_threshold']; ?>">
                    <p class="info-locked">Poniżej tej ilości system wyświetli alert w panelu.</p>
                </div>

                <div style="margin-top: 25px; display: flex; gap: 10px;">
                    <button type="submit" class="btn-akcja btn-primary" style="flex: 2;">ZAPISZ ZMIANY</button>
                    <a href="podglad.php" class="btn-akcja" style="flex: 1; background: #e9ecef; color: #495057; text-align: center; text-decoration: none;">Powrót</a>
                </div>
            </form>
        </div>
    </main>
</div>
</body>
</html>