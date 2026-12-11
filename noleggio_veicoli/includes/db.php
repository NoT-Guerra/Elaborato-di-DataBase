<?php
$host = 'localhost';       
$dbname = 'noleggio_veicoli';
$user = 'root';            
$pass = '';                // XAMPP default: root with an empty password                

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Errore nella connessione al database: " . $e->getMessage());
}
