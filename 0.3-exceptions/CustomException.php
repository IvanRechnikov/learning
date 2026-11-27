<?php

declare(strict_types=1);

class InsufficientFundsException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly float $balance,
        public readonly float $required
    ) {
        parent::__construct($message);
    }
}