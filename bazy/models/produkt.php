<?php
class Produkt {
    public static function wszystkie($conn) {
        return $conn->query("SELECT * FROM produkty");
    }
}
