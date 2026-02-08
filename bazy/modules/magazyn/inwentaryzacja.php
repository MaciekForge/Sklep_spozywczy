<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 1 && $_SESSION['rola_id'] != 3) { 
    header("Location: podglad.php"); 
    exit; 
}

$results = [];
$show_summary = false;

// Przetwarzanie wgranego pliku (PU05 pkt 3 i 4)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['file_inwentaryzacja'])) {
    $file = $_FILES['file_inwentaryzacja']['tmp_name'];
    $handle = fopen($file, "r");
    
    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
        $kod = trim($data[0]); // Kod kreskowy z pliku
        $ilosc_fizyczna = (int)$data[1]; // Ilość zczytana skanerem

        // Pobieramy dane z bazy do porównania
        $stmt = $conn->prepare("SELECT produkt_id, nazwa, dostepna_ilosc FROM produkty WHERE kod_kreskowy = ?");
        $stmt->bind_param("s", $kod);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($p = $res->fetch_assoc()) {
            $roznica = $ilosc_fizyczna - $p['dostepna_ilosc'];
            $results[] = [
                'id' => $p['produkt_id'],
                'nazwa' => $p['nazwa'],
                'kod' => $kod,
                'system' => $p['dostepna_ilosc'],
                'fizyczny' => $ilosc_fizyczna,
                'roznica' => $roznica
            ];
        }
    }
    fclose($handle);
    $show_summary = true;
}

// Ostateczna aktualizacja bazy (PU05 pkt 5)
if (isset($_POST['potwierdz_aktualizacje'])) {
    foreach ($_POST['update_data'] as $pid => $nowy_stan) {
        $stmt = $conn->prepare("UPDATE produkty SET dostepna_ilosc = ? WHERE produkt_id = ?");
        $stmt->bind_param("ii", $nowy_stan, $pid);
        $stmt->execute();
    }
    
    $log = $conn->prepare("INSERT INTO dziennik_aktywnosci (user_id, typ_akcji, opis) VALUES (?, 'Inwentaryzacja', 'Zaktualizowano stany na podstawie pliku skanera')");
    $log->bind_param("i", $_SESSION['user_id']);
    $log->execute();
    
    header("Location: podglad.php?status=inwentaryzacja_ok");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Inwentaryzacja z pliku</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .diff-pos { color: green; font-weight: bold; }
        .diff-neg { color: red; font-weight: bold; }
        .upload-area { border: 2px dashed #ccc; padding: 30px; text-align: center; background: white; border-radius: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <h1>📋 Inwentaryzacja: Plik vs Baza</h1>

        <?php if (!$show_summary): ?>
            <div class="upload-area">
                <h3>Wgraj plik ze skanera (CSV)</h3>
                <p>Format: <code>kod_kreskowy;ilosc</code></p>
                <form method="POST" enctype="multipart/form-data">
                    <input type="file" name="file_inwentaryzacja" accept=".csv,.txt" required><br><br>
                    <button type="submit" class="btn-akcja btn-primary">Porównaj dane</button>
                </form>
            </div>
        <?php else: ?>
            <form method="POST">
                <table class="stock-table">
                    <thead>
                        <tr>
                            <th>Produkt</th>
                            <th>Kod</th>
                            <th>W systemie</th>
                            <th>Fizycznie (plik)</th>
                            <th>Różnica</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $r): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['nazwa']); ?></td>
                            <td><?php echo $r['kod']; ?></td>
                            <td><?php echo $r['system']; ?></td>
                            <td><?php echo $r['fizyczny']; ?></td>
                            <td class="<?php echo ($r['roznica'] >= 0) ? 'diff-pos' : 'diff-neg'; ?>">
                                <?php echo ($r['roznica'] > 0 ? '+' : '') . $r['roznica']; ?>
                            </td>
                            <input type="hidden" name="update_data[<?php echo $r['id']; ?>]" value="<?php echo $r['fizyczny']; ?>">
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="margin-top: 20px; background: #fff9db; padding: 20px; border-radius: 8px;">
                    <p>⚠️ <strong>Uwaga:</strong> Kliknięcie przycisku zmieni stany magazynowe w bazie danych na te z pliku.</p>
                    <button type="submit" name="potwierdz_aktualizacje" class="btn-akcja btn-success">ZAKTUALIZUJ BAZĘ DANYCH</button>
                    <a href="inwentaryzacja.php" class="btn-akcja" style="background:#868e96; color:white; text-decoration:none;">ANULUJ</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
</div>
</body>
</html>