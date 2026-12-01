<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Services;

use Frl\Firda\Users\Contracts\UserRemove;
use Frl\Firda\Users\Contracts\UserUpdate;
use Frl\Firda\Users\Repositories\UserRepository;

// add() en de MailService zijn weg: aanpassen en verwijderen hebben die niet nodig
class UserService implements UserUpdate, UserRemove
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function update(int $userId, array $userProperties): void
    {
        $this->userRepository->update($userId, $userProperties);
    }

    public function remove(int $userId): void
    {
        $this->userRepository->remove($userId);
    }
}
