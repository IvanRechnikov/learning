<?php

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/WalletPayment.php';
require_once __DIR__ . '/CashPayment.php';

/*
* Данный класс позволяет добавлять новые способы оплаты, не поломав при этом код, удобно для тестирования
* Для добавления нового способа необходимо добавить всего лишь одну строку с названием и классом (как описано в методе)
* В данном случае мы не меняем логику, мы просто добавляем одну строчку с новым способом и не ломаем весь код
*/
class PaymentFactory
{
    public static function make(string $type): PaymentMethod
    {
        return match ($type) {
            'card' => new CardPayment('card'),
            'wallet' => new WalletPayment('wallet'),
            'cash' => new CashPayment('cash'),
            default => throw new InvalidArgumentException("Unknown payment type: {$type}"),
        };
    }
}