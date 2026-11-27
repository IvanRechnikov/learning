<?php

declare(strict_types=1);

class OrderService
{
    public function __construct(
        private PaymentMethod $payment
    ) {}

    public function checkout(float $amount): void
    {
        if (!$this->payment->pay($amount)) {
            throw new RuntimeException("Payment failed");
        }
    }
}