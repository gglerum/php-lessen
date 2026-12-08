<?php

declare(strict_types=1);

// De gegevens komen uit de omgeving, niet uit de code
$host = getenv('DB_HOST');
$password = getenv('DB_PASSWORD');

$pdo = new PDO("mysql:host=$host;dbname=library", 'root', $password);
$pdo->exec('CREATE TABLE IF NOT EXISTS visits (id INT AUTO_INCREMENT PRIMARY KEY)');

// Elke keer dat je de pagina laadt komt er een rij bij
$pdo->exec('INSERT INTO visits () VALUES ()');
$count = $pdo->query('SELECT COUNT(*) FROM visits')->fetchColumn();

echo "<p>Aantal bezoeken: $count</p>";
