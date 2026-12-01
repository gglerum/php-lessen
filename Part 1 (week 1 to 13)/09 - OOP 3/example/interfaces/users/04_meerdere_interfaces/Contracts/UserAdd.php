<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Contracts;

// Het contract: wie UserAdd implementeert, kan een gebruiker toevoegen
interface UserAdd
{
    public function add(array $userProperties): void;
}
