<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Services;

use Frl\Firda\Users\Contracts\UserRemove;
use Frl\Firda\Users\Contracts\UserRepository;
use Frl\Firda\Users\Contracts\UserUpdate;

// Getypt op de interface UserRepository: de service weet niet waar de gebruikers blijven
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
