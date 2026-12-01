<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Услуги | DentaSmile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-container">
    <div class="container">
        <h2>Наши услуги</h2>
        
        <div class="card">
            <h3>Консультация стоматолога</h3>
            <p>Осмотр, составление плана лечения, консультация.</p>
            <p><strong>Цена: 3000 руб.</strong></p>
        </div>
        
        <div class="card">
            <h3>Профессиональная гигиена</h3>
            <p>Ультразвуковая чистка, снятие камня, полировка.</p>
            <p><strong>Цена: 4000 руб.</strong></p>
        </div>

        <div class="card">
            <h3>Лечение кариеса</h3>
            <p>Пломбирование зубов, лечение под микроскопом.</p>
            <p><strong>Цена: 5000 руб.</strong></p>
        </div>

        <a href="new_request.php" class="btn-primary" style="margin-top: 10px;">Записаться на услугу</a>
    </div>
    <div class="nav-bottom">
        <button class="nav-item" onclick="location.href='dashboard.php'">Главная</button>
        <button class="nav-item active" onclick="location.href='services.php'">Услуги</button>
        <button class="nav-item" onclick="location.href='new_request.php'">Запись</button>
        <button class="nav-item" onclick="location.href='logout.php'">Выйти</button>
    </div>
</div>
</body>
</html>