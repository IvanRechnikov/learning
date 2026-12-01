<?php

declare(strict_types=1);

$dbh = new PDO('mysql:host=127.0.0.1;dbname=shop;charset=utf8mb4', 'laravel_user', 'root');

// 2.3 — нормальный email
$email = 'ivan@example.com';
$sql = "SELECT * FROM users WHERE email = '$email'";
$sth = $dbh->query($sql)->fetchAll(PDO::FETCH_ASSOC);
echo "=== 2.3 (нормальный email, уязвимый): " . count($sth) . " пользователей ===" . PHP_EOL;

// 2.4 — атака на уязвимый
$email = "' OR '1'='1";  // ← без пробела в начале!
$sql = "SELECT * FROM users WHERE email = '$email'";
$sth = $dbh->query($sql)->fetchAll(PDO::FETCH_ASSOC);
echo "=== 2.4 (атака, уязвимый): " . count($sth) . " пользователей ===" . PHP_EOL;

// 2.5 — атака на prepared
$stmt = $dbh->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "=== 2.5 (атака, prepared): " . count($users) . " пользователей ===" . PHP_EOL;