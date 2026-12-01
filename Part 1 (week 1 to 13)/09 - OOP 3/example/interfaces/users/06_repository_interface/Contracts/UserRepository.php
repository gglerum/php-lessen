<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Contracts;

use Frl\Firda\Users\Models\User;

// De services weten alleen dit: gebruikers kun je bewaren. Waar ze blijven maakt niet uit.
interface UserRepository
{
    public function add(User $user): void;

    public function update(int $userId, array $userProperties): void;

    public function remove(int $userId): void;

    /** @return User[] */
    public function all(): array;

    public function getNextKey(): int;
}
