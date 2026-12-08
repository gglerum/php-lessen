<?php

declare(strict_types=1);

namespace Library\Tests;

use Library\Domain\LoanService;
use Library\Infrastructure\BookRepository;
use PDO;
use PHPUnit\Framework\TestCase;

class LateFeeTest extends TestCase
{
    public function test_late_book_costs_money(): void
    {
        $service = new LoanService(new BookRepository(new PDO('sqlite::memory:')));

        // Deze test controleert alleen DAT er iets betaald moet worden, niet hoeveel
        $this->assertGreaterThan(0, $service->lateFee(20));
    }
}
