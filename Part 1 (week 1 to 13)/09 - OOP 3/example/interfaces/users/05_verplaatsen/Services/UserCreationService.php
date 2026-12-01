<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Services;

use Frl\Firda\Users\Contracts\UserAdd;
use Frl\Firda\Users\Models\User;
use Frl\Firda\Users\Repositories\UserRepository;

// Alles wat bij het aanmaken van een gebruiker hoort staat nu hier
class UserCreationService implements UserAdd
{
    private UserRepository $userRepository;

    private MailService $mailService;

    public function __construct(UserRepository $userRepository, MailService $mailService)
    {
        $this->userRepository = $userRepository;
        $this->mailService = $mailService;
    }

    // Deze method is letterlijk verplaatst vanuit UserService
    public function add(array $userProperties): void
    {
        $user = new User($this->userRepository->getNextKey(), $userProperties['name']);

        $this->userRepository->add($user);
        $this->mailService->sendWelcomeMail($user);
    }
}
