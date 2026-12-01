<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Contracts;

interface UserUpdate
{
    public function update(int $userId, array $userProperties): void;
}
