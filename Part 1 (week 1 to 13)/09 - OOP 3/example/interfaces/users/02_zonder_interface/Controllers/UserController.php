<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Controllers;

use Frl\Firda\Users\Services\UserService;

// De controller is getypt op de class UserService: alleen die past erin
class UserController
{
    public function addUser(UserService $userService, array $form): void
    {
        $userService->add($form);
    }

    public function updateUser(UserService $userService, int $id, array $form): void
    {
        $userService->update($id, $form);
    }

    public function removeUser(UserService $userService, int $id): void
    {
        $userService->remove($id);
    }
}
