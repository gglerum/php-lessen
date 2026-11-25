<?php

declare(strict_types=1);

namespace Shop\Domain;

class Product
{
    private string $sku;
    private string $name;
    private int $priceInCents;
    private Category $category;

    public function __construct(string $sku, string $name, int $priceInCents, Category $category)
    {
        $this->sku = $sku;
        $this->name = $name;
        $this->priceInCents = $priceInCents;
        $this->category = $category;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPriceInCents(): int
    {
        return $this->priceInCents;
    }

    public function getCategory(): Category
    {
        return $this->category;
    }
}
