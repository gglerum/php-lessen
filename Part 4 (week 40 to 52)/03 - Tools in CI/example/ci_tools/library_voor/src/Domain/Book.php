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
        if ($this->available) {
            return true;
        }

        return false;
    }

    public function borrow(): void
    {
        $this->available = false;
    }
}
