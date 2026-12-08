<?php

declare(strict_types=1);

namespace Library\Domain;

use Library\Infrastructure\BookRepository;

class LoanService
{
    // De Domain laag kent hier de database laag
    public function __construct(private BookRepository $books) {}

    public function lend(Book $book): void
    {
        // Tikfout in de method naam: dit crasht pas als iemand een boek leent
        if (! $book->isAvailble()) {
            return;
        }

        $book->borrow();
    }

    // De eerste 14 dagen zijn gratis, daarna 25 cent per dag
    public function lateFee( int $daysBorrowed ): int
    {
            if ($daysBorrowed <= 14) { return 0; }

        $recievedDays = $daysBorrowed - 14;

        return $recievedDays * 25;
    }
}
