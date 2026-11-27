<?php

declare(strict_types=1);

require_once __DIR__ . '/AbstractPayment.php';

class WalletPayment extends AbstractPayment
{
    public function pay(float $amount): bool
    {
        $this->log('Оплата начата');
        echo "Оплата кошельком: {$amount} руб." . PHP_EOL;

        return true;
    }
}