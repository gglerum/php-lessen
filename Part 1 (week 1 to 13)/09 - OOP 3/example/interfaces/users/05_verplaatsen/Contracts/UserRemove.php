<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Contracts;

interface UserRemove
{
    public function remove(int $userId): void;
}
