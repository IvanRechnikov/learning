<?php

declare(strict_types=1);

interface PaymentMethod 
{
    public function pay(float $amount): bool;
}