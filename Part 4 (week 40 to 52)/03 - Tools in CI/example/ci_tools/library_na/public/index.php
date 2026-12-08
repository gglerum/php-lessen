<?php

declare(strict_types=1);

use Library\Http\SearchController;
use Library\Infrastructure\BookRepository;

// Zonder Composer, zodat je de pagina ook zo kunt starten
require __DIR__.'/../src/Infrastructure/BookRepository.php';
require __DIR__.'/../src/Http/SearchController.php';

// Headers die de browser vertellen wat niet mag
header_remove('X-Powered-By');
header("Content-Security-Policy: default-src 'self'; frame-ancestors 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');

// Een database in het geheugen: elke request begint opnieuw
$pdo = new PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE books (title TEXT, author TEXT)');
$pdo->exec("INSERT INTO books VALUES ('Dune', 'Frank Herbert'), ('Emma', 'Jane Austen')");

(new SearchController(new BookRepository($pdo)))->show();
