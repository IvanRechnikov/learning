<?php

require_once __DIR__ . '/Address.php';

class User
{
    public function __construct(
        public ?string $name,
        public ?Address $address
    ) {}
}
