<?php

declare(strict_types=1);

namespace Library\Http;

use Library\Infrastructure\BookRepository;

class SearchController
{
    public function __construct(private readonly BookRepository $books) {}

    public function show(): void
    {
        // Iemand kan ook ?q[]=x sturen: dan is het een array en geen tekst
        $term = $_GET['q'] ?? '';
        if (! is_string($term)) {
            $term = '';
        }

        // Alles wat van de bezoeker komt wordt eerst ge-escaped
        echo '<h1>Results for '.htmlspecialchars($term).'</h1>';

        echo '<ul>';
        foreach ($this->books->search($term) as $book) {
            echo '<li>'.htmlspecialchars($book['title']).' - '.htmlspecialchars($book['author']).'</li>';
        }
        echo '</ul>';
    }
}
