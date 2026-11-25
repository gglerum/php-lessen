<?php

declare(strict_types=1);

namespace Shop\Contracts;

interface Inventory
{
    public function available(string $sku): int;

    // Haalt het aantal uit de voorraad. false als er te weinig is (dan verandert er niets)
    public function reserve(string $sku, int $quantity): bool;

    // Zet een eerder gereserveerd aantal terug in de voorraad
    public function release(string $sku, int $quantity): void;
}
