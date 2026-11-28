<?php

declare(strict_types=1);

namespace Ivan\MyPackage;

class Greeter
{
    public function greet(string $name): string
    {
        return "Привет, {$name}!";
    }
}