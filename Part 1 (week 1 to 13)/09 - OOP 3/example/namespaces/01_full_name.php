<?php

declare(strict_types=1);

require_once __DIR__ . '/Models/User.php';
require_once __DIR__ . '/Admin/User.php';

// De volledige naam: de namespace, een backslash en de naam van de class
$user = new \Frl\Firda\Namespaces\Models\User();
$admin = new \Frl\Firda\Namespaces\Admin\User();

echo $user->describe() . "\n";
echo $admin->describe() . "\n";

// ::class geeft de volledige naam als string
echo $user::class . "\n";
echo $admin::class . "\n";
