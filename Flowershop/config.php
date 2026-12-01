<?php
session_start();

$host = 'localhost';
$dbname = 'sanekk';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $adminHash = password_hash('Dent123', PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = 'Doctor123'");
    $stmt->execute();
    
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO users (login, password, Fio, number, email, role) VALUES ('Doctor123', ?, 'Главный врач', '89991234567', 'doctor@dentasmile.ru', 'admin')");
        $stmt->execute([$adminHash]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE login = 'Doctor123'");
        $stmt->execute([$adminHash]);
    }
    
} catch (PDOException $e) {
    die("Ошибка БД: " . $e->getMessage());
}
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>