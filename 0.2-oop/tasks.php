<?php

declare(strict_types=1);

// ============================================
// Задача 1 — Интерфейс и реализации
// ============================================

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/WalletPayment.php';
require_once __DIR__ . '/CashPayment.php';

$methods = [new CardPayment('card'), new WalletPayment('wallet'), new CashPayment('cash')];

$amount = 100;

foreach ($methods as $method) {
    // $method->pay($amount);
}

// ============================================
// Задача 2 — Полиморфизм
// ============================================

/* 
*   Не используем условные конструкции, потому что мы в самой фукнкции передаем
*   нужный нам объект
*   Полиморфизм - способность разных объектов отвечать на вызов одного метода по своему
*   При добавлении нового объекта, допустим CryptoPayment, функция не изменится
*/
function processPayment(PaymentMethod $method, float $amount): void
{
    $method->pay($amount);
}

foreach ($methods as $method) {
    // processPayment($method, $amount);
}

// ============================================
// Задача 3 — Абстрактный класс
// ============================================

$methods = [
    new CardPayment('card'),
    new WalletPayment('wallet'),
    new CashPayment('cash'),
];

foreach ($methods as $method) {
    //processPayment($method, $amount);
}

// ============================================
// Задача 4 — Фабрика (закрываем OCP)
// ============================================

require_once __DIR__ . '/PaymentFactory.php';

// Проверка 1: валидный тип
$method = PaymentFactory::make('card');
//processPayment($method, $amount);

// Проверка 2: неизвестный тип (должно выбросить исключение)
try {
    //PaymentFactory::make('crypto');
} catch (InvalidArgumentException $e) {
    //echo "Ошибка: " . $e->getMessage() . PHP_EOL;
}

// ============================================
// Задача 5 — DI
// ============================================

require_once __DIR__ . '/OrderService.php';

// Проверка 1: card
$service = new OrderService(PaymentFactory::make('card'));
$service->checkout(100);

// Проверка 2: wallet (проверяем заменяемость)
$service2 = new OrderService(PaymentFactory::make('wallet'));
$service2->checkout(50);

// Проверка 3: неизвестный тип — падает на фабрике
try {
    $service3 = new OrderService(PaymentFactory::make('crypto'));
    $service3->checkout(100);
} catch (InvalidArgumentException $e) {
    echo "Ошибка: " . $e->getMessage() . PHP_EOL;
}