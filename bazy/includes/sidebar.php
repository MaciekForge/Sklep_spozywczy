<?php
// Pobieramy rolę z sesji (1-kierownik, 2-klient, 3-pracownik)
$rola = $_SESSION['rola_id'] ?? 0;
?>

<nav class="sidebar" style="
    width: 240px;
    height: calc(100vh - 60px);
    background: #f1f3f5;
    border-right: 1px solid #dee2e6;
    position: fixed;
    top: 60px;
    left: 0;
    z-index: 1000;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 20px 0;
    box-sizing: border-box;
">
    <div class="sidebar-menu" style="display: flex; flex-direction: column; gap: 5px;">
        <a href="/xampp/bazy/index.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500; transition: 0.2s;">📊 Podgląd</a>

        <?php if($rola == 3): ?>
            <a href="/xampp/bazy/modules/kasa/kasa.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">🛒 Obsługa kasy</a>
            <a href="/xampp/bazy/modules/magazyn/podglad.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">📦 Magazyn</a>
            <a href="/xampp/bazy/modules/rezerwacje/lista.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">📅 Rezerwacje</a>
        <?php endif; ?>

        <?php if($rola == 1): ?>
            <a href="/xampp/bazy/modules/kasa/kasa.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">🛒 Kasa</a>
            <a href="/xampp/bazy/modules/magazyn/podglad.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">📦 Magazyn</a>
            <a href="/xampp/bazy/modules/pracownicy/lista.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;;">👔 Pracownicy</a>
            <a href="/xampp/bazy/modules/raporty/generuj.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">📈 Raporty</a>
                        <a href="/xampp/bazy/modules/rezerwacje/lista.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">📅 Rezerwacje</a>

        <?php endif; ?>

        <?php if($rola == 2): ?>
            <a href="/xampp/bazy/modules/koszyk/produkty.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">🛒 Katalog produktów</a>
            <a href="/xampp/bazy/modules/koszyk/koszyk.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">🛍️ Mój koszyk</a>
            <a href="/xampp/bazy/modules/koszyk/moje_zamowienia.php" style="padding: 12px 25px; text-decoration: none; color: #495057; font-weight: 500;">📑 Moje rezerwacje</a>
        <?php endif; ?>
    </div>

    <div style="padding: 20px; border-top: 1px solid #dee2e6;">
        <a href="/xampp/bazy/logout.php" style="color: #e03131; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px;">
            ✕ Wyloguj się
        </a>
    </div>
</nav>