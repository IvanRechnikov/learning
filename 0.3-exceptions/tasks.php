<?php

declare(strict_types=1);

// ============================================
// Задача 1 — try / catch / finally
// ============================================

function divide(float $a, float $b): float
{
    if ($b === 0.0) {
        throw new InvalidArgumentException('Division by zero');
    }

    return $a / $b;
}

try {
    // echo "Результат: " . divide(10, 2) . PHP_EOL;
} catch (InvalidArgumentException $e) {
    // echo "Ошибка: " . $e->getMessage() . PHP_EOL;
} finally {
    // echo "Операция завершена" . PHP_EOL;
}

try {
    // echo "Результат: " . divide(10, 0) . PHP_EOL;
} catch (InvalidArgumentException $e) {
    // echo "Ошибка: " . $e->getMessage() . PHP_EOL;
} finally {
    // echo "Операция завершена" . PHP_EOL;
}

// ============================================
// Задача 2 — Своё исключение
// ============================================

require_once __DIR__ . '/CustomException.php';

function withdraw(float $balance, float $amount): float
{
    if ($amount > $balance) {
        throw new InsufficientFundsException('Недостаточно средств', $balance, $amount);
    }

    return $balance - $amount;
}

try {
    // echo "Новый баланс: " . withdraw(100, 30) . PHP_EOL;
} catch (InsufficientFundsException $e) {
    // echo "Ошибка: " . $e->getMessage() . PHP_EOL;
}

try {
    // echo "Новый баланс: " . withdraw(100, 200) . PHP_EOL;
} catch (InsufficientFundsException $e) {
    // echo "Ошибка: " . $e->getMessage() . PHP_EOL;
    // echo "Баланс: {$e->balance}, требуется: {$e->required}" . PHP_EOL;
}

// ============================================
// Задача 3 — Цепочка исключений (previous)
// ============================================

require_once __DIR__ . '/PaymentFailedException.php';

function processPaymentReal(float $amount): void
{
    try {
        // эмуляция сбоя шлюза
        throw new RuntimeException("Gateway timeout");
    } catch (RuntimeException $e) {
        // оборачиваем в наше исключение, СОХРАНЯЯ previous
        throw new PaymentFailedException(
            'Оплата не прошла: ' . $e->getMessage(),
            previous: $e
        );
    }
}

try {
    processPaymentReal(100);
} catch (PaymentFailedException $e) {
    echo "Ошибка: " . $e->getMessage() . PHP_EOL;
    echo "Причина: " . $e->getPrevious()?->getMessage() . PHP_EOL;
}