<?php
$host = "localhost";
$dbnaam = "pc_webshop";
$gebruiker = "root";
$wachtwoord = "";

try {
    $db = new PDO("mysql:host=$host;dbname=$dbnaam;charset=utf8mb4", $gebruiker, $wachtwoord);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database fout: " . $e->getMessage());
}
?>
