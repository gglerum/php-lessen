<?php

declare(strict_types=1);

namespace Library\Infrastructure;

use PDO;

class BookRepository
{
    public function __construct(private readonly PDO $pdo) {}

    /** @return array<mixed> */
    public function search(string $title): array
    {
        // Prepared statement: de zoekterm is data en nooit een stuk SQL
        $statement = $this->pdo->prepare('SELECT title, author FROM books WHERE title LIKE :title');
        $statement->execute(['title' => "%$title%"]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
