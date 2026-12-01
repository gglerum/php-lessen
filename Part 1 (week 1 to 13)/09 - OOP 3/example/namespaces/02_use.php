<?php

declare(strict_types=1);

require_once __DIR__ . '/Models/User.php';
require_once __DIR__ . '/Admin/User.php';

// use maakt de korte naam bruikbaar, as geeft een andere naam
use Frl\Firda\Namespaces\Admin\User as AdminUser;
use Frl\Firda\Namespaces\Models\User;

$user = new User();
$admin = new AdminUser();

echo $user->describe() . "\n";
echo $admin->describe() . "\n";

// AdminUser is alleen een bijnaam in dit bestand, de echte naam verandert niet
echo $admin::class . "\n";
