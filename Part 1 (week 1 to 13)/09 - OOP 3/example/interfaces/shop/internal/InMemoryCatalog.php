<?php

declare(strict_types=1);

namespace Shop\Internal;

// BLACK BOX: je hoeft deze class niet te lezen en mag hem niet gebruiken.
// Werk alleen met de interfaces in contracts/.

use Shop\Contracts\ProductCatalog;
use Shop\Domain\Category;
use Shop\Domain\Product;

class InMemoryCatalog implements ProductCatalog
{
    private array $products = [];

    public function __construct()
    {
        $this->add(new Product('BOOK-1', 'PHP voor beginners', 2500, Category::Books));
        $this->add(new Product('BOOK-2', 'Clean Code', 3900, Category::Books));
        $this->add(new Product('GAME-1', 'Schaakset', 4500, Category::Games));
        $this->add(new Product('GAME-2', 'Spelcomputer', 49900, Category::Games));
        $this->add(new Product('SHIRT-1', 'PHP T-shirt', 1999, Category::Clothing));
    }

    private function add(Product $product): void
    {
        $this->products[$product->getSku()] = $product;
    }

    public function find(string $sku): ?Product
    {
        return $this->products[$sku] ?? null;
    }

    public function byCategory(Category $category): array
    {
        return array_values(array_filter(
            $this->products,
            fn(Product $product) => $product->getCategory() === $category
        ));
    }
}
