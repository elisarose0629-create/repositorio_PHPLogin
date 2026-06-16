<?php
$server = 'localhost';
$username = 'root';
$password = '062900';
$database = 'auth';

try {
    $conn = new PDO("mysql:host=$server; dbname=$database;", $username, $password);
} catch(PDOException $e) {
    die("Conexión falló: " . $e->getMessage());
}
?>