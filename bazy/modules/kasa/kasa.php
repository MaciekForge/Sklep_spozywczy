<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Sprawdzenie uprawnień (Kierownik = 1, Pracownik = 3)
$rola = $_SESSION['rola_id'] ?? 0;
if ($rola != 1 && $rola != 3) {
    header("Location: ../../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$error_msg = "";

// Sprawdzamy, czy pracownik ma aktywną transakcję (typ_platnosci = 'Oczekuje')
$sql_check = "SELECT transakcja_id FROM transakcje_kasowe 
              WHERE id_pracownika = ? AND typ_platnosci = 'Oczekuje' 
              ORDER BY data_transakcji DESC LIMIT 1";
$stmt = $conn->prepare($sql_check);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$aktywna_transakcja = $res->fetch_assoc();

// Inicjalizacja nowej transakcji
if (isset($_POST['nowa_transakcja'])) {
    $ins = $conn->prepare("INSERT INTO transakcje_kasowe (id_pracownika, typ_platnosci) VALUES (?, 'Oczekuje')");
    $ins->bind_param("i", $user_id);
    $ins->execute();
    header("Location: kasa.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Obsługa kasy sklepowej</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .kasa-container { display: flex; gap: 20px; padding: 20px; }
        .paragon-box { flex: 2; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .podsumowanie-box { flex: 1; background: #f1f3f5; padding: 25px; border-radius: 12px; border: 1px solid #dee2e6; display: flex; flex-direction: column; }
        .tabela-produkty { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .tabela-produkty th { border-bottom: 2px solid #dee2e6; text-align: left; padding: 12px; color: #495057; }
        .tabela-produkty td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        .btn-akcja { padding: 12px 20px; cursor: pointer; border-radius: 6px; border: none; font-weight: bold; transition: 0.2s; }
        .btn-primary { background: #228be6; color: white; }
        .btn-primary:hover { background: #1c7ed6; }
        .btn-success { background: #40c057; color: white; width: 100%; font-size: 1.1rem; margin-top: auto; }
        .btn-success:hover { background: #37b24d; }
        .input-kod { flex: 1; padding: 12px; border: 1px solid #ced4da; border-radius: 6px; font-size: 1rem; }
        .remove-link { color: #fa5252; text-decoration: none; font-size: 1.2rem; padding: 5px 10px; }
        .remove-link:hover { background: #fff5f5; border-radius: 4px; }
    </style>
</head>
<body>

<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px; box-sizing: border-box;">
        <h1 style="margin-bottom: 10px;"> Obsługa kasy sklepowej</h1>

        <?php if (!$aktywna_transakcja): ?>
            <div style="background: white; border-radius: 12px; text-align: center; padding: 80px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
                <h2 style="color: #adb5bd; margin-bottom: 30px;">Kasa gotowa do pracy</h2>
                <form method="POST">
                    <button type="submit" name="nowa_transakcja" class="btn-akcja btn-primary" style="font-size: 1.2rem; padding: 15px 40px;">
                        OTWÓRZ NOWĄ TRANSAKCJĘ
                    </button>
                </form>
            </div>
        <?php else: ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <p style="font-size: 1.1rem;">Transakcja: <strong>#<?php echo $aktywna_transakcja['transakcja_id']; ?></strong> | Sprzedawca: <strong><?php echo htmlspecialchars($_SESSION['login']); ?></strong></p>
            </div>
            
            <div class="kasa-container">
                <div class="paragon-box">
                    <form action="dodaj_produkt.php" method="POST" style="display: flex; gap: 10px; margin-bottom: 20px;">
                        <input type="hidden" name="transakcja_id" value="<?php echo $aktywna_transakcja['transakcja_id']; ?>">
                        <input type="text" name="kod_kreskowy" class="input-kod" placeholder="Wpisz lub zeskanuj kod kreskowy..." autofocus required>
                        <input type="number" name="ilosc" value="1" min="1" style="width: 70px; padding: 10px; border: 1px solid #ced4da; border-radius: 6px;">
                        <button type="submit" class="btn-akcja btn-primary">DODAJ</button>
                    </form>

                    <table class="tabela-produkty">
                        <thead>
                            <tr>
                                <th>Produkt</th>
                                <th>Cena jedn.</th>
                                <th>Ilość</th>
                                <th>Suma</th>
                                <th style="width: 50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $tid = $aktywna_transakcja['transakcja_id'];
                            // Pobieranie pozycji z bazy
                            $sql_items = "SELECT pp.pozycja_id, p.nazwa, pp.ilosc, pp.cena_jednostkowa_sprzedazy 
                                          FROM pozycje_paragonu pp 
                                          JOIN produkty p ON pp.produkt_id = p.produkt_id 
                                          WHERE pp.id_transakcji = ?";
                            $stmt_items = $conn->prepare($sql_items);
                            $stmt_items->bind_param("i", $tid);
                            $stmt_items->execute();
                            $res_items = $stmt_items->get_result();
                            
                            $suma_calkowita = 0;
                            if ($res_items->num_rows > 0):
                                while($row = $res_items->fetch_assoc()): 
                                    $wartosc = $row['ilosc'] * $row['cena_jednostkowa_sprzedazy'];
                                    $suma_calkowita += $wartosc;
                            ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['nazwa']); ?></strong></td>
                                    <td><?php echo number_format($row['cena_jednostkowa_sprzedazy'], 2, ',', ' '); ?> zł</td>
                                    <td><?php echo $row['ilosc']; ?> szt.</td>
                                    <td><strong><?php echo number_format($wartosc, 2, ',', ' '); ?> zł</strong></td>
                                    <td style="text-align: center;">
                                        <a href="usun_produkt.php?id=<?php echo $row['pozycja_id']; ?>&transakcja_id=<?php echo $tid; ?>" 
                                           class="remove-link" title="Usuń pozycję"
                                           onclick="return confirm('Czy na pewno usunąć ten produkt z paragonu?')">
                                           &times;
                                        </a>
                                    </td>
                                </tr>
                            <?php 
                                endwhile; 
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 40px; color: #adb5bd;">Paragon jest pusty. Dodaj pierwszy produkt.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="podsumowanie-box">
                    <h3 style="margin-top: 0; color: #495057;">DO ZAPŁATY</h3>
                    <div style="font-size: 2.8rem; font-weight: 800; color: #212529; margin: 20px 0; letter-spacing: -1px;">
                        <?php echo number_format($suma_calkowita, 2, ',', ' '); ?> <span style="font-size: 1.2rem;">PLN</span>
                    </div>

                    <form action="finalizuj_transakcje.php" method="POST" style="flex-grow: 1; display: flex; flex-direction: column;">
                        <input type="hidden" name="transakcja_id" value="<?php echo $tid; ?>">
                        <input type="hidden" name="kwota_calkowita" value="<?php echo $suma_calkowita; ?>">
                        
                        <p style="font-weight: 600; margin-bottom: 10px;">Metoda płatności:</p>
                        <select name="typ_platnosci" required style="width: 100%; padding: 12px; border-radius: 6px; border: 1px solid #ced4da; font-size: 1rem; margin-bottom: 20px;">
                            <option value="Gotówka"> Gotówka</option>
                            <option value="Karta"> Karta płatnicza</option>
                        </select>
                        
                        <button type="submit" class="btn-akcja btn-success" <?php echo ($suma_calkowita <= 0) ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : ''; ?>>
                            ZATWIERDŹ PŁATNOŚĆ
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </main>
</div>

</body>
</html>