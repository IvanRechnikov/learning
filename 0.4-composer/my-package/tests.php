<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Ivan\MyPackage\Calculator;
use Ivan\MyPackage\Greeter;

$calc = new Calculator();
echo "2 + 3 = " . $calc->add(2, 3) . PHP_EOL;
echo "2 * 3 = " . $calc->multiply(2, 3) . PHP_EOL;

$greeter = new Greeter();
echo $greeter->greet('Иван') . PHP_EOL;