<?php

declare(strict_types=1);

namespace Library\Infrastructure;

use PDO;

class BookRepository
{
    public function __construct(private PDO $pdo) {}

    /** @return list<array{title: string, author: string}> */
    public function search(string $title): array
    {
        // De zoekterm wordt zo in de query geplakt
        $statement = $this->pdo->query("SELECT title, author FROM books WHERE title LIKE '%$title%'");

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
