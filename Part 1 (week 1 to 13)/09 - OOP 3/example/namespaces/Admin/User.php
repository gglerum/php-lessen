<?php

declare(strict_types=1);

namespace Frl\Firda\Namespaces\Admin;

// Dezelfde naam als Models\User, maar een andere class
class User
{
    public function describe(): string
    {
        return 'Een beheerder';
    }
}
