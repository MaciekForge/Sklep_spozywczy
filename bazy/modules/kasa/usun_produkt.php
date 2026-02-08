<?php
require_once "../../includes/auth.php";
require_once "../../config/db.php";

if (isset($_GET['id']) && isset($_GET['transakcja_id'])) {
    $pozycja_id = (int)$_GET['id'];
    $tid = (int)$_GET['transakcja_id'];
    $user_id = $_SESSION['user_id'];

    // 1. Pobieramy dane o pozycji, zanim ją usuniemy (żeby wiedzieć co i ile zwrócić do magazynu)
    $stmt = $conn->prepare("SELECT produkt_id, ilosc FROM pozycje_paragonu WHERE pozycja_id = ?");
    $stmt->bind_param("i", $pozycja_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $pozycja = $res->fetch_assoc();
        $pid = $pozycja['produkt_id'];
        $ilosc = $pozycja['ilosc'];

        // 2. Usuwamy pozycję z paragonu
        $del = $conn->prepare("DELETE FROM pozycje_paragonu WHERE pozycja_id = ?");
        $del->bind_param("i", $pozycja_id);
        
        if ($del->execute()) {
            // 3. Zwracamy towar do magazynu (dostepna_ilosc + usunięta ilość)
            $update = $conn->prepare("UPDATE produkty SET dostepna_ilosc = dostepna_ilosc + ? WHERE produkt_id = ?");
            $update->bind_param("ii", $ilosc, $pid);
            $update->execute();

            // 4. Logujemy usunięcie w dzienniku aktywnosci
            $opis = "Usunięto pozycję o ID " . $pozycja_id . " z transakcji #" . $tid;
            $log = $conn->prepare("INSERT INTO dziennik_aktywnosci (user_id, typ_akcji, opis) VALUES (?, 'Korekta kasy', ?)");
            $log->bind_param("is", $user_id, $opis);
            $log->execute();
        }
    }
}

// Powrót do kasy
header("Location: kasa.php");
exit;