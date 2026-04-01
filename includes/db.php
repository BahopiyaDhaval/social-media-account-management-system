<?php
$host = '127.0.0.1';
$dbname = 'social_manager';
$username = 'root';
$password = 'Jenil@2007';

try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=social_manager;charset=utf8", 'root', 'Jenil@2007');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
