<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Models;

class User
{
    public readonly int $id;

    public readonly string $name;

    public function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }
}
