<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

// Tylko Kierownik (1) może dodawać nowe produkty
if ($_SESSION['rola_id'] != 1) { 
    header("Location: podglad.php"); 
    exit; 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nazwa = $_POST['nazwa'];
    $kod = $_POST['kod_kreskowy'];
    $cena = (float)$_POST['cena'];
    $ilosc = (int)$_POST['dostepna_ilosc'];
    $prog = (int)$_POST['reorder_threshold'];
    $data_w = $_POST['data_waznosci'];

    $sql = "INSERT INTO produkty (nazwa, kod_kreskowy, cena, dostepna_ilosc, reorder_threshold, data_waznosci) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdiis", $nazwa, $kod, $cena, $ilosc, $prog, $data_w);
    
    if ($stmt->execute()) {
        header("Location: podglad.php?msg=added");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj nowy produkt</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Kontener centrujący formularz na środku dostępnej przestrzeni */
        .centered-container {
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Góra formularza nie za nisko */
            min-height: calc(100vh - 150px);
            padding-top: 20px;
        }

        .form-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            width: 100%;
            max-width: 550px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .form-group { margin-bottom: 20px; }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #495057; 
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            font-size: 1rem;
            box-sizing: border-box; /* Ważne, żeby padding nie rozpychał inputa */
        }

        .btn-submit {
            background: #2b8a3e;
            color: white;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
        }

        .btn-submit:hover { background: #237032; }
        
        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #adb5bd;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-cancel:hover { color: #868e96; }
    </style>
</head>
<body>
    <?php include "../../includes/header.php"; ?>
    
    <div style="display: flex;">
        <?php include "../../includes/sidebar.php"; ?>
        
        <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); background: #f8f9fa;">
            <div class="centered-container">
                <div class="form-card">
                    <h1 style="text-align: center; margin-bottom: 30px; color: #212529;"> Nowy Produkt</h1>
                    
                    <form method="POST">
                        <div class="form-group">
                            <label>Pełna nazwa produktu</label>
                            <input type="text" name="nazwa" class="form-control" placeholder="np. Masło Ekstra 200g" required autofocus>
                        </div>

                        <div class="form-group">
                            <label>Kod kreskowy (EAN)</label>
                            <input type="text" name="kod_kreskowy" class="form-control" placeholder="Zeskanuj lub wpisz kod" required>
                        </div>

                        <div style="display: flex; gap: 15px;">
                            <div class="form-group" style="flex: 1;">
                                <label>Cena sprzedaży (zł)</label>
                                <input type="number" step="0.01" name="cena" class="form-control" placeholder="0.00" required>
                            </div>
                            <div class="form-group" style="flex: 1;">
                                <label>Stan początkowy</label>
                                <input type="number" name="dostepna_ilosc" class="form-control" value="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Próg ostrzegawczy (ilość)</label>
                            <input type="number" name="reorder_threshold" class="form-control" value="10">
                            <small style="color: #adb5bd;">System podświetli produkt, gdy zostanie go mniej niż ta liczba.</small>
                        </div>

                        <div class="form-group">
                            <label>Data ważności</label>
                            <input type="date" name="data_waznosci" class="form-control">
                        </div>

                        <button type="submit" class="btn-submit">ZAPISZ W MAGAZYNIE</button>
                        
                        <a href="podglad.php" class="btn-cancel">← Wróć do listy bez zapisywania</a>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>