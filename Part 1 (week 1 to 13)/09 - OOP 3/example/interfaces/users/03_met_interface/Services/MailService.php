<?php

declare(strict_types=1);

namespace Frl\Firda\Users\Services;

use Frl\Firda\Users\Models\User;

class MailService
{
    public function sendWelcomeMail(User $user): void
    {
        // We versturen niet echt een mail, we laten alleen zien dat het gebeurt
        echo "Welcome $user->name\n";
    }
}
