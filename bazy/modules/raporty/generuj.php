<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Tylko Administrator ma dostęp do raportów
if ($_SESSION['rola_id'] != 1) {
    header("Location: ../../index.php");
    exit;
}

// Pobieranie dat z filtra (domyślnie dzisiaj)
$data_od = $_GET['data_od'] ?? date('Y-m-d');
$data_do = $_GET['data_do'] ?? date('Y-m-d');

// 1. OGÓLNY WYNIK FINANSOWY (z Twojej nowej tabeli transakcje_kasowe)
$sql_sprzedaz = "SELECT 
                    COUNT(*) as liczba_akcji, 
                    SUM(kwota_calkowita) as suma_utargu 
                 FROM transakcje_kasowe 
                 WHERE data_transakcji BETWEEN '$data_od 00:00:00' AND '$data_do 23:59:59'";
$res_sprzedaz_raw = $conn->query($sql_sprzedaz);
$res_sprzedaz = ($res_sprzedaz_raw) ? $res_sprzedaz_raw->fetch_assoc() : ['liczba_akcji' => 0, 'suma_utargu' => 0];

// 2. BESTSELLERY - Czego zeszło najwięcej?
// Łączymy zamówienia zakończone z produktami w koszyku
$sql_bestsellers = "SELECT p.nazwa, SUM(pwk.ilosc) as suma_sztuk 
                    FROM produkty_w_koszyku pwk
                    JOIN produkty p ON pwk.produkt_id = p.produkt_id
                    JOIN koszyk_online ko ON pwk.koszyk_id = ko.koszyk_id
                    JOIN zamowienia z ON ko.koszyk_id = z.koszyk_id
                    WHERE z.STATUS IN ('Odebrane', 'Wysłane', 'Zakończone')
                    AND z.data_zamowienia BETWEEN '$data_od 00:00:00' AND '$data_do 23:59:59'
                    GROUP BY p.produkt_id
                    ORDER BY suma_sztuk DESC LIMIT 5";
$res_bestsellers = $conn->query($sql_bestsellers);

// 3. RANKING FINANSOWY PRACOWNIKÓW - Kto zarobił najwięcej kasy?
$sql_worker_money = "SELECT u.imie, u.nazwisko, u.login,
                       COUNT(t.transakcja_id) as liczba_transakcji,
                       SUM(t.kwota_calkowita) as suma_kasy 
                     FROM uzytkownicy u 
                     JOIN transakcje_kasowe t ON u.user_id = t.id_pracownika 
                     WHERE t.data_transakcji BETWEEN '$data_od 00:00:00' AND '$data_do 23:59:59'
                     GROUP BY u.user_id
                     ORDER BY suma_kasy DESC";
$res_worker_money = $conn->query($sql_worker_money);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Zaawansowane Raporty Sprzedaży</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .report-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; }
        .stat-box { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); border-top: 4px solid #228be6; }
        .stat-box.success { border-top-color: #40c057; }
        .stat-box.orange { border-top-color: #fd7e14; }
        
        .filter-bar { background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 25px; display: flex; gap: 20px; align-items: center; border: 1px solid #dee2e6; }
        .table-mini { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-mini th { background: #f1f3f5; padding: 10px; text-align: left; font-size: 0.85rem; }
        .table-mini td { padding: 12px 10px; border-bottom: 1px solid #f1f3f5; }
        
        .big-number { font-size: 2.5rem; font-weight: 800; color: #2b8a3e; line-height: 1; }
        .sub-number { font-size: 1.3rem; color: #40c057; font-weight: 600; margin-top: 5px; }
        .badge-qty { background: #e7f5ff; color: #1971c2; padding: 3px 8px; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>

<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <header>
            <h1> Raport finanoswy</h1>
            <p>Dane finansowe na podstawie transakcji.</p>
        </header>

        <form method="GET" class="filter-bar">
            <strong>Okres raportu:</strong>
            <input type="date" name="data_od" value="<?php echo $data_od; ?>">
            <input type="date" name="data_do" value="<?php echo $data_do; ?>">
            <button type="submit" class="btn-akcja btn-primary" style="cursor:pointer; padding: 8px 15px;">Aktualizuj dane</button>
        </form>

        <div class="report-grid">
            <div class="stat-box success">
                <h3> Przychód Całkowity</h3>
                <div class="big-number"><?php echo number_format($res_sprzedaz['suma_utargu'] ?? 0, 2, ',', ' '); ?> zł</div>
                <div class="sub-number">z <?php echo $res_sprzedaz['liczba_akcji']; ?> transakcji</div>
            </div>

            <div class="stat-box orange">
                <h3> Najpopularniejsze Produkty</h3>
                <table class="table-mini">
                    <thead><tr><th>Nazwa produktu</th><th style="text-align:right;">Sprzedano</th></tr></thead>
                    <tbody>
                        <?php if($res_bestsellers && $res_bestsellers->num_rows > 0): ?>
                            <?php while($bp = $res_bestsellers->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($bp['nazwa']); ?></td>
                                <td style="text-align:right;"><span class="badge-qty"><?php echo $bp['suma_sztuk']; ?> szt.</span></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="2" style="text-align:center; padding: 20px; color:#adb5bd;">Brak sprzedaży produktów</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="stat-box" style="grid-column: span 2; border-top-color: #7950f2;">
                <h3>Najlepsi sprzedawcy</h3>
                <table class="table-mini">
                    <thead>
                        <tr>
                            <th>Pracownik</th>
                            <th>Login</th>
                            <th style="text-align:center;">Liczba operacji</th>
                            <th style="text-align:right;">Przychód</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($res_worker_money && $res_worker_money->num_rows > 0): ?>
                            <?php while($wm = $res_worker_money->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($wm['imie'] . " " . $wm['nazwisko']); ?></strong></td>
                                <td><code><?php echo htmlspecialchars($wm['login']); ?></code></td>
                                <td style="text-align:center;"><?php echo $wm['liczba_transakcji']; ?></td>
                                <td style="text-align:right; color: #2b8a3e; font-weight: bold; font-size: 1.1rem;">
                                    <?php echo number_format($wm['suma_kasy'], 2, ',', ' '); ?> zł
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="4" style="text-align:center; padding: 20px; color:#adb5bd;">Brak zarejestrowanych transakcji dla pracowników</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>