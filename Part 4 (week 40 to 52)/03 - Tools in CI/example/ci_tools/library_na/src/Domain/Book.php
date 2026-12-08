<?php

declare(strict_types=1);

namespace Library\Domain;

class Book
{
    public function __construct(
        public readonly string $title,
        public readonly string $author,
        private bool $available = true,
    ) {}

    public function isAvailable(): bool
    {
        return $this->available;
    }

    public function borrow(): void
    {
        $this->available = false;
    }
}
