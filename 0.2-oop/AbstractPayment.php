<?php

declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

/*
* Реализуем абстрактный класс, потому что появились общие методы по типу log, __construct
* Также добавляем абстрактный метод, для дальнейшего его реализации в дочерних классах
* Метод pay абстрактный, потому что метод должен быть реализован по своему в дочерних классах, в отличие от метода log (подходит общая реализация)
*/

abstract class AbstractPayment implements PaymentMethod
{
    protected string $gateway;

    public function __construct(string $gateway)
    {
        $this->gateway = $gateway;
    }

    abstract public function pay(float $amount): bool;

    protected function log(string $msg): void
    {
        echo "[Gateway {$this->gateway}] {$msg}" . PHP_EOL;
    }
}
