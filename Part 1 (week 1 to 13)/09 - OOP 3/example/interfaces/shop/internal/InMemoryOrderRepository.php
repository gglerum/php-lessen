<?php

declare(strict_types=1);

namespace Shop\Internal;

// BLACK BOX: je hoeft deze class niet te lezen en mag hem niet gebruiken.

use Shop\Contracts\OrderRepository;
use Shop\Domain\Order;

class InMemoryOrderRepository implements OrderRepository
{
    private array $orders = [];
    private int $lastId = 1000;

    public function nextId(): int
    {
        return ++$this->lastId;
    }

    public function save(Order $order): void
    {
        $this->orders[$order->getId()] = $order;
    }

    public function find(int $id): ?Order
    {
        return $this->orders[$id] ?? null;
    }
}
