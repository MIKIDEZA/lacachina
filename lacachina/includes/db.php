<?php
$host = "sql308.infinityfree.com";
$db   = "if0_39693058_lacachina";  // <-- nombre real de la DB
$user = "if0_39693058";
$pass = "muertoll00xx";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
