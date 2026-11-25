<?php

declare(strict_types=1);

namespace Shop\Contracts;

use Shop\Domain\Category;
use Shop\Domain\Product;

interface ProductCatalog
{
    // Geeft null terug als de sku niet bestaat
    public function find(string $sku): ?Product;

    /** @return Product[] */
    public function byCategory(Category $category): array;
}
