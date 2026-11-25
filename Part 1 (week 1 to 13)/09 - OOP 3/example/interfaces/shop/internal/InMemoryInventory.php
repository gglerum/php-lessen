<?php

declare(strict_types=1);

namespace Shop\Internal;

// BLACK BOX: je hoeft deze class niet te lezen en mag hem niet gebruiken.

use Shop\Contracts\Inventory;

class InMemoryInventory implements Inventory
{
    private array $stock = [
        'BOOK-1' => 5,
        'BOOK-2' => 1,
        'GAME-1' => 3,
        'GAME-2' => 2,
        'SHIRT-1' => 0,
    ];

    public function available(string $sku): int
    {
        return $this->stock[$sku] ?? 0;
    }

    public function reserve(string $sku, int $quantity): bool
    {
        if ($this->available($sku) < $quantity) {
            return false;
        }

        $this->stock[$sku] -= $quantity;
        return true;
    }

    public function release(string $sku, int $quantity): void
    {
        $this->stock[$sku] = $this->available($sku) + $quantity;
    }
}
