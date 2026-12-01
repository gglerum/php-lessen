<?php

declare(strict_types=1);

namespace Frl\Firda\Namespaces;

// Classes van PHP zelf staan niet in een namespace. Die haal je op met use (of met \ ervoor).
use InvalidArgumentException;

function checkName(string $name): void
{
    // Functies van PHP, zoals strlen(), vindt PHP vanzelf
    if (strlen($name) === 0) {
        throw new InvalidArgumentException('Een naam mag niet leeg zijn');
    }

    echo "Naam is goed: $name\n";
}

checkName('Anna');

try {
    checkName('');
} catch (InvalidArgumentException $exception) {
    echo $exception::class . ': ' . $exception->getMessage() . "\n";
}

// Zonder use zoekt PHP een class in de huidige namespace, en daar staat hij niet:
// haal de use hierboven weg en je krijgt
// Error: Class "Frl\Firda\Namespaces\InvalidArgumentException" not found
