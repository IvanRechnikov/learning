<?php

declare(strict_types=1);

$pdo = new PDO('mysql:host=127.0.0.1;dbname=shop;charset=utf8mb4', 'laravel_user', 'root');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function transferBad(PDO $pdo, int $fromId, int $toId, float $amount): void
{
    // 1. Списать с $fromId
    $stmt = $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE id = ?");
    $stmt->execute([$amount, $fromId]);
    // UPDATE accounts SET balance = balance - ? WHERE id = ?
    
    // 2. Эмуляция ошибки банка
    throw new RuntimeException("Bank declined");
    
    // 3. Зачислить на $toId
    $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE id = ?");
    $stmt->execute([$amount, $toId]);
    // UPDATE accounts SET balance = balance + ? WHERE id = ?
}


function transferGood(PDO $pdo, int $fromId, int $toId, float $amount): void
{
    $pdo->beginTransaction();
    try {
        // 1. Списать с $fromId
        $stmt = $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE id = ?");
        $stmt->execute([$amount, $fromId]);

        throw new RuntimeException("Bank declined");

        // 2. Зачислить на $toId
        $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$amount, $toId]);

        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollback();
        throw $e;
    }
}

echo "=== Тест 1: transferBad (без транзакции) ===" . PHP_EOL;

echo "До: ";
print_r($pdo->query("SELECT id, balance FROM accounts")->fetchAll(PDO::FETCH_ASSOC));

try {
    transferBad($pdo, 1, 2, 100);
} catch (RuntimeException $e) {
    echo "Поймали: " . $e->getMessage() . PHP_EOL;
}

echo "После: ";
print_r($pdo->query("SELECT id, balance FROM accounts")->fetchAll(PDO::FETCH_ASSOC));

$pdo->exec("UPDATE accounts SET balance = 1000 WHERE id = 1");
$pdo->exec("UPDATE accounts SET balance = 500 WHERE id = 2");

echo "=== Тест 2: transferGood (с транзакцией) ===" . PHP_EOL;

echo "До: ";
print_r($pdo->query("SELECT id, balance FROM accounts")->fetchAll(PDO::FETCH_ASSOC));

try {
    transferGood($pdo, 1, 2, 100);
} catch (RuntimeException $e) {
    echo "Поймали: " . $e->getMessage() . PHP_EOL;
}

echo "После: ";
print_r($pdo->query("SELECT id, balance FROM accounts")->fetchAll(PDO::FETCH_ASSOC));