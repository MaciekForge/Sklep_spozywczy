<?php 
require_once "includes/auth.php"; 
require_once "config/db.php";

$rola = $_SESSION['rola_id'] ?? 0; 
$user_id = $_SESSION['user_id'] ?? 0;

// Inicjalizacja zmiennych
$niski_stan = 0;
$count_pack = 0;
$count_pickup = 0;
$ostatnia_transakcja = "--.--.---- --:--";
$liczba_pracownikow = 0;
$w_koszyku = 0;
$status_ostatniego = "Brak rezerwacji";

// --- LOGIKA DLA KIEROWNIKA (1) I PRACOWNIKA (3) ---
if ($rola == 1 || $rola == 3) {
    // 1. Magazyn (Produkty poniżej progu)
    $res_mag = $conn->query("SELECT COUNT(*) as alerty FROM produkty WHERE dostepna_ilosc <= reorder_threshold");
    if ($res_mag) $niski_stan = $res_mag->fetch_assoc()['alerty'];

// 1. Do spakowania (wszystkie Nowe)
$res_p = $conn->query("SELECT COUNT(*) as ile FROM zamowienia WHERE STATUS = 'Nowe'");
$count_pack = $res_p ? $res_p->fetch_assoc()['ile'] : 0;

// 2. Gotowe do odbioru (Status Zrealizowane + Metoda odbior_osobisty)
$res_o = $conn->query("SELECT COUNT(*) as ile FROM zamowienia z 
                       JOIN koszyk_online ko ON z.koszyk_id = ko.koszyk_id 
                       WHERE z.STATUS = 'Zrealizowane' AND ko.metoda_dostawy != 'wysylka'");
$count_pickup = $res_o ? $res_o->fetch_assoc()['ile'] : 0;


    // 4. Ostatnia transakcja
    $res_t = $conn->query("SELECT data_transakcji FROM transakcje_kasowe WHERE typ_platnosci != 'Oczekuje' ORDER BY data_transakcji DESC LIMIT 1");
    if ($res_t && $res_t->num_rows > 0) {
        $last = $res_t->fetch_assoc();
        $ostatnia_transakcja = date("d.m.Y H:i", strtotime($last['data_transakcji']));
    }
}

// --- LOGIKA TYLKO DLA KIEROWNIKA (1) ---
if ($rola == 1) {
    $res_u = $conn->query("SELECT COUNT(*) as suma FROM uzytkownicy WHERE rola_id = 3");
    if ($res_u) $liczba_pracownikow = $res_u->fetch_assoc()['suma'];
}

// --- LOGIKA DLA KLIENTA (2) ---
if ($rola == 2) {
    $res_k = $conn->query("SELECT SUM(pwk.ilosc) as ile 
                           FROM produkty_w_koszyku pwk 
                           JOIN koszyk_online ko ON pwk.koszyk_id = ko.koszyk_id 
                           WHERE ko.user_id = $user_id AND ko.status = 'Aktywny'");
    if ($res_k) {
        $val = $res_k->fetch_assoc()['ile'];
        $w_koszyku = $val ? $val : 0;
    }

    $res_z = $conn->query("SELECT status FROM zamowienia WHERE user_id = $user_id ORDER BY zamowienia_id DESC LIMIT 1");
    if ($res_z && $res_z->num_rows > 0) $status_ostatniego = $res_z->fetch_assoc()['status'];
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Panel Główny - System Bazy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { margin: 0; background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .content-container { margin-top: 60px; margin-left: 240px; padding: 40px; box-sizing: border-box; }
        .main-card { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 30px; }
        .stat-card { background: #fff; padding: 25px; border-radius: 12px; border: 1px solid #e9ecef; border-left: 6px solid #228be6; transition: transform 0.2s; position: relative; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .stat-card h3 { margin: 0 0 15px 0; font-size: 0.9rem; color: #868e96; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card p { font-size: 1rem; margin: 10px 0; color: #212529; }
        .stat-card strong { font-size: 1.2rem; color: #228be6; }
        .btn-link { display: inline-block; margin-top: 15px; text-decoration: none; font-weight: 600; font-size: 0.85rem; color: #228be6; border-bottom: 1px solid transparent; }
        .btn-link:hover { border-bottom: 1px solid #228be6; }
        .alert-num { color: #e03131 !important; }
    </style>
</head>
<body>

<?php include "includes/header.php"; ?>
<?php include "includes/sidebar.php"; ?>

<div class="content-container">
    <main class="main-card">
        <h1>Witaj, <?php echo htmlspecialchars($_SESSION['login']); ?>!</h1>
        <p style="color: #868e96;">Zalogowano jako: <strong><?php 
            if($rola == 1) echo "Kierownik"; 
            elseif($rola == 3) echo "Pracownik"; 
            else echo "Klient"; 
        ?></strong></p>

        <div class="dashboard-grid">
            
            <?php if ($rola == 1 || $rola == 3): ?>
                <div class="stat-card" style="border-left-color: #f08c00;">
                    <h3>Magazyn</h3>
                    <p>Niski stan produktów: <strong class="<?php echo ($niski_stan > 0) ? 'alert-num' : ''; ?>"><?php echo $niski_stan; ?></strong></p>
                    <a href="modules/magazyn/podglad.php" class="btn-link">Zobacz produkty</a>
                </div>

                <div class="stat-card" style="border-left-color: #4c6ef5;">
                    <h3>Zamówienia Online</h3>
                    <p> Do spakowania: <strong><?php echo $count_pack; ?></strong></p>
                    <p> Gotowe do odbioru: <strong><?php echo $count_pickup; ?></strong></p>
                    <a href="modules/rezerwacje/lista.php" class="btn-link">Zarządzaj rezerwacjami →</a>
                </div>

                <div class="stat-card" style="border-left-color: #40c057;">
                    <h3>Kasa</h3>
                    <p>Ostatnia sprzedaż: <br><strong><?php echo $ostatnia_transakcja; ?></strong></p>
                    <a href="modules/kasa/kasa.php" class="btn-link">Otwórz kasę →</a>
                </div>
            <?php endif; ?>

            <?php if ($rola == 1): ?>
                <div class="stat-card" style="border-left-color: #212529;">
                    <h3>Pracownicy</h3>
                    <p>Aktywny personel: <strong><?php echo $liczba_pracownikow; ?></strong></p>
                    <a href="modules/pracownicy/lista.php" class="btn-link">Zarządzaj zespołem →</a>
                </div>
            <?php endif; ?>

            <?php if ($rola == 2): ?>
                <div class="stat-card" style="border-left-color: #be4bdb;">
                    <h3>Mój Koszyk</h3>
                    <p>Ilość produktów: <strong><?php echo $w_koszyku; ?></strong></p>
                    <a href="modules/koszyk/koszyk.php" class="btn-link">Przejdź do koszyka →</a>
                </div>

                <div class="stat-card" style="border-left-color: #228be6;">
                    <h3>Moje Zamówienia</h3>
                    <p>Ostatni status: <br><strong><?php echo $status_ostatniego; ?></strong></p>
                    <a href="modules/koszyk/moje_zamowienia.php" class="btn-link">Szczegóły →</a>
                </div>
            <?php endif; ?>

        </div>
    </main>
</div>

</body>
</html>