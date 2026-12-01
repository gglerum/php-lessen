<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Controllers;

use Frl\Firda\Users\Contracts\UserAdd;
use Frl\Firda\Users\Services\UserService;

class UserController
{
    // Elke class die UserAdd implementeert past hier
    public function addUser(UserAdd $userService, array $form): void
    {
        $userService->add($form);
    }

    // Deze twee doen we in de volgende stap, die vragen nog de class zelf
    public function updateUser(UserService $userService, int $id, array $form): void
    {
        $userService->update($id, $form);
    }

    public function removeUser(UserService $userService, int $id): void
    {
        $userService->remove($id);
    }
}
