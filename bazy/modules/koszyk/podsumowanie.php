<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if ($_SESSION['rola_id'] != 2) { header("Location: ../../index.php"); exit; }
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Podsumowanie i Płatność</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        .summary-card { max-width: 600px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .form-section { margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0; }
        .form-section h3 { margin-bottom: 15px; color: #333; }
        .option-group { display: flex; flex-direction: column; gap: 10px; }
        .option-label { display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 10px; border: 1px solid #eee; border-radius: 6px; transition: 0.2s; }
        .option-label:hover { background: #f8f9fa; }
        
        /* Styl dla zablokowanych opcji */
        .disabled-option { opacity: 0.4; cursor: not-allowed; background: #f8f9fa; color: #adb5bd; border-color: #ddd; }
        .disabled-option input { cursor: not-allowed; }
    </style>
    <script>
        function updateForm(method) {
            const addressSection = document.getElementById('sekcja_adresu');
            
            // Etykiety (Labels)
            const labelKarta = document.getElementById('label_karta');
            const labelGotowka = document.getElementById('label_gotowka');
            const labelBlik = document.getElementById('label_blik');
            
            // Przyciski (Inputs)
            const radioKarta = document.getElementById('radio_karta');
            const radioGotowka = document.getElementById('radio_gotowka');
            const radioBlik = document.getElementById('radio_blik');

            if (method === 'wysylka') {
                // --- LOGIKA DLA WYSYŁKI ---
                addressSection.style.display = 'block';
                document.getElementById('adres_textarea').required = true;

                // Blokujemy Gotówkę i Kartę
                labelKarta.classList.add('disabled-option');
                labelGotowka.classList.add('disabled-option');
                radioKarta.disabled = true;
                radioGotowka.disabled = true;

                // Odblokowujemy i wymuszamy BLIK
                labelBlik.classList.remove('disabled-option');
                radioBlik.disabled = false;
                radioBlik.checked = true;
            } else {
                // --- LOGIKA DLA ODBIORU OSOBISTEGO ---
                addressSection.style.display = 'none';
                document.getElementById('adres_textarea').required = false;

                // Odblokowujemy Gotówkę i Kartę
                labelKarta.classList.remove('disabled-option');
                labelGotowka.classList.remove('disabled-option');
                radioKarta.disabled = false;
                radioGotowka.disabled = false;

                // Blokujemy BLIK (płatność ma być na miejscu)
                labelBlik.classList.add('disabled-option');
                radioBlik.disabled = true;
                
                // Jeśli BLIK był zaznaczony, przełącz na gotówkę
                if(radioBlik.checked) {
                    radioGotowka.checked = true;
                }
            }
        }

        // Uruchomienie skryptu przy starcie strony
        window.onload = function() {
            // Sprawdź, co jest zaznaczone domyślnie (zazwyczaj odbiór)
            const selectedMethod = document.querySelector('input[name="metoda_dostawy"]:checked').value;
            updateForm(selectedMethod);
        };
    </script>
</head>
<body>
<?php include "../../includes/header.php"; ?>
<div style="display: flex;">
    <?php include "../../includes/sidebar.php"; ?>
    <main style="margin-left: 240px; margin-top: 60px; width: calc(100% - 240px); padding: 40px;">
        <div class="summary-card">
            <h1>🚚 Finalizacja zamówienia</h1>
            
            <form action="zatwierdz.php" method="POST">
                <div class="form-section">
                    <h3>1. Sposób dostawy</h3>
                    <div class="option-group">
                        <label class="option-label">
                            <input type="radio" name="metoda_dostawy" value="odbior_osobisty" checked onclick="updateForm('odbior_osobisty')"> 
                            Odbiór osobisty w sklepie
                        </label>
                        <label class="option-label">
                            <input type="radio" name="metoda_dostawy" value="wysylka" onclick="updateForm('wysylka')"> 
                            Przesyłka kurierska (płatność BLIK)
                        </label>
                    </div>
                    
                    <div id="sekcja_adresu" style="display: none; margin-top: 15px;">
                        <textarea id="adres_textarea" name="adres_dostawy" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;" placeholder="Wpisz pełny adres do wysyłki..."></textarea>
                    </div>
                </div>

                <div class="form-section">
                    <h3>2. Metoda płatności</h3>
                    <div class="option-group">
                        <label class="option-label" id="label_gotowka">
                            <input type="radio" name="metoda_platnosci" id="radio_gotowka" value="gotowka" checked> 
                            Gotówka (na miejscu w sklepie)
                        </label>
                        <label class="option-label" id="label_karta">
                            <input type="radio" name="metoda_platnosci" id="radio_karta" value="karta"> 
                            Karta płatnicza (na miejscu w sklepie)
                        </label>
                        <label class="option-label" id="label_blik">
                            <input type="radio" name="metoda_platnosci" id="radio_blik" value="blik"> 
                            BLIK (płatność online teraz)
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-akcja btn-primary" style="width: 100%; padding: 18px; font-size: 1.2rem; border-radius: 8px; cursor: pointer; border: none; background: #228be6; color: white; font-weight: bold; transition: background 0.2s;">
                    Zatwierdzam i zamawiam →
                </button>
            </form>
        </div>
    </main>
</div>
</body>
</html>