<?php

declare(strict_types=1);

require __DIR__ . '/load.php';

use Frl\Firda\Users\Controllers\UserController;
use Frl\Firda\Users\Repositories\UserRepository;
use Frl\Firda\Users\Services\MailService;
use Frl\Firda\Users\Services\UserCreationService;
use Frl\Firda\Users\Services\UserService;

$repository = new UserRepository();
// Dit is het enige stuk dat verandert: welk object we waarvoor gebruiken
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
