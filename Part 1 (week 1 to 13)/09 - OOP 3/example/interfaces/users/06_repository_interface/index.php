<?php

declare(strict_types=1);

require __DIR__ . '/load.php';

use Frl\Firda\Users\Contracts\UserRepository;
use Frl\Firda\Users\Controllers\UserController;
use Frl\Firda\Users\Repositories\InMemoryUserRepository;
use Frl\Firda\Users\Repositories\JsonUserRepository;
use Frl\Firda\Users\Services\MailService;
use Frl\Firda\Users\Services\UserCreationService;
use Frl\Firda\Users\Services\UserService;

// Precies dezelfde stappen, voor welke repository we ook meegeven
function demo(UserRepository $repository): void
{
    echo $repository::class . "\n";

    $creation = new UserCreationService($repository, new MailService());
    $service = new UserService($repository);
    $controller = new UserController();

    $controller->addUser($creation, ['name' => 'Anna']);
    $controller->addUser($creation, ['name' => 'Bob']);
    $controller->updateUser($service, 2, ['name' => 'Bobby']);
    $controller->removeUser($service, 1);

    foreach ($repository->all() as $user) {
        echo "$user->id: $user->name\n";
    }
}

// Elke keer een leeg bestand in de tijdelijke map van je computer
$path = sys_get_temp_dir() . '/users_les_interfaces.json';
if (file_exists($path)) {
    unlink($path);
}

demo(new InMemoryUserRepository());
demo(new JsonUserRepository($path));

echo file_get_contents($path) . "\n";
