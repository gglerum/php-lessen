<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Repositories;

use Frl\Firda\Users\Contracts\UserRepository;
use Frl\Firda\Users\Models\User;

// Bewaart de gebruikers in een array, dus alleen zolang het script draait
class InMemoryUserRepository implements UserRepository
{
    private array $users = [];

    public function add(User $user): void
    {
        $this->users[$user->id] = $user;
    }

    public function update(int $userId, array $userProperties): void
    {
        // De properties van User zijn readonly: aanpassen doen we door een nieuwe User te maken
        $this->users[$userId] = new User($userId, $userProperties['name']);
    }

    public function remove(int $userId): void
    {
        unset($this->users[$userId]);
    }

    /** @return User[] */
    public function all(): array
    {
        return $this->users;
    }

    public function getNextKey(): int
    {
        return $this->users === [] ? 1 : max(array_keys($this->users)) + 1;
    }
}
