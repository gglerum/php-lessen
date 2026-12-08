<?php

declare(strict_types=1);

namespace Library\Http;

use Library\Infrastructure\BookRepository;

class SearchController
{
    public function __construct(private BookRepository $books) {}

    public function show(): void
    {
        $term = (string) ($_GET['q'] ?? '');

        // De invoer van de bezoeker gaat zo de HTML in
        echo "<h1>Results for $term</h1>";

        echo '<ul>';
        foreach ($this->books->search($term) as $book) {
            echo '<li>'.htmlspecialchars($book['title']).' - '.htmlspecialchars($book['author']).'</li>';
        }
        echo '</ul>';
    }
}
