<?php

declare(strict_types=1);

require __DIR__ . '/load.php';

use Frl\Firda\Users\Controllers\UserController;
use Frl\Firda\Users\Repositories\UserRepository;
use Frl\Firda\Users\Services\MailService;
use Frl\Firda\Users\Services\UserService;

$repository = new UserRepository();
$service = new UserService($repository, new MailService());
$controller = new UserController();

$controller->addUser($service, ['name' => 'Anna']);
$controller->addUser($service, ['name' => 'Bob']);
$controller->updateUser($service, 2, ['name' => 'Bobby']);
$controller->removeUser($service, 1);

foreach ($repository->all() as $user) {
    echo "$user->id: $user->name\n";
}
