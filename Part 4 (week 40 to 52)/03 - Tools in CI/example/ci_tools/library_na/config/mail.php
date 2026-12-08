<?php

declare(strict_types=1);

// Instellingen voor de herinneringsmails
return [
    'host' => 'smtp.library.test',
    'username' => 'reminders@library.test',
    // Het geheim staat niet in de code maar in de omgeving van de server
    'api_key' => getenv('MAIL_API_KEY'),
];
