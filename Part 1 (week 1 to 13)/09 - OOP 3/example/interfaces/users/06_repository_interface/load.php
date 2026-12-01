<?php

declare(strict_types=1);

// Autoloading komt later, voor nu laden we elk bestand zelf.
// De volgorde maakt uit: een interface moet geladen zijn voor de class die hem implementeert.
require_once __DIR__ . '/Contracts/UserAdd.php';
require_once __DIR__ . '/Contracts/UserUpdate.php';
require_once __DIR__ . '/Contracts/UserRemove.php';
require_once __DIR__ . '/Contracts/UserRepository.php';
require_once __DIR__ . '/Models/User.php';
require_once __DIR__ . '/Repositories/InMemoryUserRepository.php';
require_once __DIR__ . '/Repositories/JsonUserRepository.php';
require_once __DIR__ . '/Services/MailService.php';
require_once __DIR__ . '/Services/UserService.php';
require_once __DIR__ . '/Services/UserCreationService.php';
require_once __DIR__ . '/Controllers/UserController.php';
