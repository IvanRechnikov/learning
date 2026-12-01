<?php

declare(strict_types=1);

$pdo = new PDO('mysql:host=127.0.0.1;dbname=shop;charset=utf8mb4', 'laravel_user', 'root');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$start1 = microtime(true);
// N+1: 1 запрос на пользователей + N запросов на заказы каждого
$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

$queryCount = 1;  // первый запрос

foreach ($users as $user) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
    $stmt->execute([$user['id']]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $queryCount++;
    echo "{$user['name']}: " . count($orders) . " заказов" . PHP_EOL;
}

$elapsed1 = microtime(true) - $start1;
echo "Всего запросов: {$queryCount}" . PHP_EOL;
echo "Время: " . round($elapsed1 * 1000, 2) . " ms" . PHP_EOL;

$start2 = microtime(true);

$users = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);

$queryCount = 1;  // первый запрос

$usersIds = array_column($users, 'id');
$placeholders = implode(',', array_fill(0, count($usersIds), '?'));

// Решение: 1 запрос на пользователей + 1 запрос на заказы всех
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id IN ($placeholders)");
$queryCount++;  // второй запрос
$stmt->execute($usersIds);
$allOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$ordersByUser = [];
foreach ($allOrders as $order) {
    $ordersByUser[$order['user_id']][] = $order;
}

foreach ($users as $user) {
    $count = count($ordersByUser[$user['id']] ?? []);
    echo "{$user['name']}: {$count} заказов" . PHP_EOL;
}


$elapsed2 = microtime(true) - $start2;
echo "Всего запросов: {$queryCount}" . PHP_EOL;
echo "Время: " . round($elapsed2 * 1000, 2) . " ms" . PHP_EOL;