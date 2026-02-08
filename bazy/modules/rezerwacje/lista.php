<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Sprawdzenie uprawnień: Pracownik (3) lub Administrator (1)
if ($_SESSION['rola_id'] != 3 && $_SESSION['rola_id'] != 1) {
    header("Location: ../../index.php");
    exit;
}

// Zapytanie SQL:
// Pobieramy zamówienia Nowe (do spakowania) 
// ORAZ te Zrealizowane, które są do odbioru osobistego (czekają na 'rozlicz')
$sql = "SELECT z.zamowienia_id, z.data_zamowienia, z.kwota, z.STATUS, 
               u.imie, u.nazwisko, 
               ko.metoda_dostawy, ko.adres_dostawy
        FROM zamowienia z
        JOIN uzytkownicy u ON z.user_id = u.user_id
        JOIN koszyk_online ko ON z.koszyk_id = ko.koszyk_id
        WHERE z.STATUS = 'Nowe' 
           OR (z.STATUS = 'Zrealizowane' AND ko.metoda_dostawy = 'odbior_osobisty')
        ORDER BY z.data_zamowienia ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Rezerwacje - Zarządzanie</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .status-pill { padding: 5px 15px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; display: inline-block; }
        .status-nowe { background: #fff4e6; color: #d9480f; border: 1px solid #ffd8a8; }
        .status-ready { background: #ebfbee; color: #2b8a3e; border: 1px solid #b2f2bb; }
        .status-shipped { background: #e7f5ff; color: #1971c2; border: 1px solid #a5d8ff; }
        
        .btn-rozlicz { background: #40c057; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: background 0.2s; }
        .btn-rozlicz:hover { background: #37b24d; }
        
        .btn-spakuj { background: #228be6; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; }
        .btn-spakuj:hover { background: #1c7ed6; }

        .btn-anuluj { background: #fa5252; color: white; border: none; padding: 8px 15px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: background 0.2s; }
        .btn-anuluj:hover { background: #e03131; }

        .action-cell { display: flex; gap: 8px; align-items: center; }
        .msg-success { background: #d3f9d8; color: #2b8a3e; padding: 10px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #b2f2bb; }
    </style>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        
        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'anulowano'): ?>
            <div class="msg-success">✅ Zamówienie zostało anulowane, a produkty wróciły na magazyn.</div>
        <?php endif; ?>

        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h1> Zarządzanie rezerwacjami</h1>
            <span style="background: #f1f3f5; padding: 10px 20px; border-radius: 8px;">
                Aktywne zadania: <strong><?php echo $result->num_rows; ?></strong>
            </span>
        </header>

        <table class="stock-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Klient</th>
                    <th>Metoda</th>
                    <th>Wartość</th>
                    <th>Status</th>
                    <th>Akcja</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $row['zamowienia_id']; ?></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($row['data_zamowienia'])); ?></td>
                        <td><?php echo htmlspecialchars($row['imie'] . " " . $row['nazwisko']); ?></td>
                        <td>
                            <?php echo ($row['metoda_dostawy'] === 'wysylka') ? ' Wysyłka' : ' Odbiór'; ?>
                        </td>
                        <td><strong><?php echo number_format($row['kwota'], 2, ',', ' '); ?> zł</strong></td>
                        <td>
                            <?php if($row['STATUS'] == 'Nowe'): ?>
                                <span class="status-pill status-nowe">Nowe / Do spakowania</span>
                            <?php elseif($row['metoda_dostawy'] == 'wysylka'): ?>
                                <span class="status-pill status-shipped">Wysłane</span>
                            <?php else: ?>
                                <span class="status-pill status-ready">Gotowe do odbioru</span>
                            <?php endif; ?>
                        </td>
                        <td class="action-cell">
                            <?php if($row['STATUS'] == 'Nowe'): ?>
                                <a href="wysylka.php?id=<?php echo $row['zamowienia_id']; ?>" class="btn-spakuj">spakuj</a>
                                
                                <form action="anuluj_zamowienie.php" method="POST" onsubmit="return confirm('Czy na pewno anulować? Towar wróci na stan.');" style="margin:0;">
                                    <input type="hidden" name="zamowienie_id" value="<?php echo $row['zamowienia_id']; ?>">
                                    <button type="submit" class="btn-anuluj">anuluj</button>
                                </form>

                            <?php elseif($row['metoda_dostawy'] == 'odbior_osobisty'): ?>
                                <form action="finalizuj_odbior.php" method="POST" style="margin:0;">
                                    <input type="hidden" name="zamowienie_id" value="<?php echo $row['zamowienia_id']; ?>">
                                    <button type="submit" class="btn-rozlicz">rozlicz</button>
                                </form>

                                <form action="anuluj_zamowienie.php" method="POST" onsubmit="return confirm('Klient nie odebrał? Anulowanie przywróci towar na magazyn.');" style="margin:0;">
                                    <input type="hidden" name="zamowienie_id" value="<?php echo $row['zamowienia_id']; ?>">
                                    <button type="submit" class="btn-anuluj">anuluj</button>
                                </form>

                            <?php else: ?>
                                <span style="color: #868e96; font-size: 0.85rem; font-style: italic;">Przekazano kurierowi</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align: center; padding: 50px; color: #868e96;">Brak aktywnych zamówień.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>