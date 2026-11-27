<?php

declare(strict_types=1);

require_once __DIR__ . '/AbstractPayment.php';

class CardPayment extends AbstractPayment
{
    public function pay(float $amount): bool
    {
        $this->log('Оплата начата');
        echo "Оплата картой: {$amount} руб." . PHP_EOL;

        return true;
    }
}