<?php

declare(strict_types=1);

namespace Library\Tests;

use Library\Domain\Book;
use Library\Domain\LoanService;
use PHPUnit\Framework\TestCase;

class LateFeeTest extends TestCase
{
    public function test_first_two_weeks_are_free(): void
    {
        $service = new LoanService;

        // Precies op de grens testen: dag 14 is nog gratis
        $this->assertSame(0, $service->lateFee(14));
    }

    public function test_late_book_costs_25_cents_a_day(): void
    {
        $service = new LoanService;

        $this->assertSame(25, $service->lateFee(15));
        $this->assertSame(150, $service->lateFee(20));
    }

    public function test_lending_makes_the_book_unavailable(): void
    {
        $book = new Book('Dune', 'Frank Herbert');

        // Eerst controleren dat een nieuw boek beschikbaar is
        $this->assertTrue($book->isAvailable());

        (new LoanService)->lend($book);

        $this->assertFalse($book->isAvailable());
    }
}
