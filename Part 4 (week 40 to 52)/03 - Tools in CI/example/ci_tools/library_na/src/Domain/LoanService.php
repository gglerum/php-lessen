<?php

declare(strict_types=1);

namespace Library\Domain;

class LoanService
{
    public function lend(Book $book): void
    {
        if (! $book->isAvailable()) {
            return;
        }

        $book->borrow();
    }

    // De eerste 14 dagen zijn gratis, daarna 25 cent per dag
    public function lateFee(int $daysBorrowed): int
    {
        if ($daysBorrowed <= 14) {
            return 0;
        }

        $lateDays = $daysBorrowed - 14;

        return $lateDays * 25;
    }
}
