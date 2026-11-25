<?php

declare(strict_types=1);

namespace Shop\Contracts;

use Shop\Domain\Order;

interface OrderRepository
{
    // Geeft het volgende vrije ordernummer. Elke aanroep geeft een nieuw nummer
    public function nextId(): int;

    public function save(Order $order): void;

    public function find(int $id): ?Order;
}
