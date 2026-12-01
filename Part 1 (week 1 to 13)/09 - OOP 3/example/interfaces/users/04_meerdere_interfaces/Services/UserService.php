<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Services;

use Frl\Firda\Users\Contracts\UserAdd;
use Frl\Firda\Users\Contracts\UserRemove;
use Frl\Firda\Users\Contracts\UserUpdate;
use Frl\Firda\Users\Models\User;
use Frl\Firda\Users\Repositories\UserRepository;

class UserService implements UserAdd, UserUpdate, UserRemove
{
    private UserRepository $userRepository;

    private MailService $mailService;

    public function __construct(UserRepository $userRepository, MailService $mailService)
    {
        $this->userRepository = $userRepository;
        $this->mailService = $mailService;
    }

    public function add(array $userProperties): void
    {
        $user = new User($this->userRepository->getNextKey(), $userProperties['name']);

        $this->userRepository->add($user);
        $this->mailService->sendWelcomeMail($user);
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
