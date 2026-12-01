<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Controllers;

use Frl\Firda\Users\Contracts\UserAdd;
use Frl\Firda\Users\Contracts\UserRemove;
use Frl\Firda\Users\Contracts\UserUpdate;

// Elke method vraagt alleen wat zij nodig heeft. Er staat geen enkele service class meer in.
class UserController
{
    public function addUser(UserAdd $userService, array $form): void
    {
        $userService->add($form);
    }

    public function updateUser(UserUpdate $userService, int $id, array $form): void
    {
        $userService->update($id, $form);
    }

    public function removeUser(UserRemove $userService, int $id): void
    {
        $userService->remove($id);
    }
}
