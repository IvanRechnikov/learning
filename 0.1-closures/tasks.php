<?php

declare(strict_types=1);

// ============================================
// Задача 1: array_filter с use
// ============================================

$products = [
    ['name' => 'Ноутбук', 'price' => 80000, 'in_stock' => true],
    ['name' => 'Мышь', 'price' => 1500, 'in_stock' => true],
    ['name' => 'Монитор', 'price' => 30000, 'in_stock' => false],
    ['name' => 'Клавиатура', 'price' => 5000, 'in_stock' => true],
    ['name' => 'Наушники', 'price' => 8000, 'in_stock' => false],
];

// твой код здесь

$maxPrice = 10000;

$newProducts = array_filter($products, function ($product) use ($maxPrice) {
    return $product['price'] < $maxPrice;
});

foreach ($newProducts as $product) {
    //echo $product['name'] . PHP_EOL;
}

// ============================================
// Задача 2: то же через fn()
// ============================================

// твой код здесь

$newProductsTwo = array_filter($products, fn($product) => $product['price'] < $maxPrice);

foreach ($newProductsTwo as $product) {
    //echo $product['name'] . PHP_EOL;
}

// ============================================
// Задача 3: use & (ссылка)
// ============================================

$numbers = [1, 2, 3, 4, 5];

$sum = 0;

// Без & PHP передал бы в замыкание КОПИЮ $sum (=0).
// Изменения внутри замыкания ($sum += $num) меняли бы копию,
// а внешняя $sum осталась бы 0. С & — передаётся ссылка
// на ту же область памяти, поэтому изменения видны снаружи.
array_walk($numbers, function ($num) use (&$sum) {
    $sum += $num;
});

//echo $sum . PHP_EOL;

// ============================================
// Задача 4 — usort с замыканием
// ============================================

usort($products, function($a, $b) {
    return $b['price'] <=> $a['price'];
});

foreach ($products as $product) {
   //echo $product['price'] . PHP_EOL;
}

// ============================================
// Задача 5 — match
// ============================================

function httpStatus(int $code): string
{
    return match ($code) {
        200, 201, 204 => 'Success',
        301, 302 => 'Redirect',
        400, 401, 403, 404 => 'Client Error',
        500, 502, 503 => 'Server Error',
        default => 'Unknown'
    };
}

$statuses = [200, 404, 500, 999];

foreach ($statuses as $status)
{
    //echo httpStatus($status) . PHP_EOL;
}

// ============================================
// Задача 6 — ?-> + классы (последняя основная)
// ============================================

//Подключаем классы тут, а не в начале (потому что тестовая среда, необходимо исключительно для задания)
require_once __DIR__ . '/User.php';

$user = new User('Иван', null);

//echo $user?->address?->city ?? 'Город не указан';

// ============================================
// Задача 7 (со звёздочкой) — compose
// ============================================

function compose(callable $f, callable $g): callable {
    return fn($x) => $f($g($x));
}

$addOne = fn($x) => $x + 1;
$double = fn($x) => $x * 2;

$combined = compose($addOne, $double);

echo $combined(5); // должно быть 11: сначала 5*2=10, потом 10+1=11