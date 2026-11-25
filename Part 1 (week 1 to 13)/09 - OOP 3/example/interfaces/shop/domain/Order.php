<?php

declare(strict_types=1);

namespace Shop\Domain;

class Order
{
    private int $id;
    private string $customer;
    // Sleutel is de sku, waarde is het aantal: ['BOOK-1' => 2]
    private array $lines;
    private int $totalInCents;
    private OrderStatus $status;

    public function __construct(int $id, string $customer, array $lines, int $totalInCents, OrderStatus $status)
    {
        $this->id = $id;
        $this->customer = $customer;
        $this->lines = $lines;
        $this->totalInCents = $totalInCents;
        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCustomer(): string
    {
        return $this->customer;
    }

    public function getLines(): array
    {
        return $this->lines;
    }

    public function getTotalInCents(): int
    {
        return $this->totalInCents;
    }

    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    public function setStatus(OrderStatus $status): void
    {
        $this->status = $status;
    }
}
