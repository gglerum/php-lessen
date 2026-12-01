<?php

declare(strict_types=1);

// Een backed enum: elke case heeft een vaste waarde, bijvoorbeeld voor een database of formulier
enum UserRole: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Member = 'member';
}

// Van case naar waarde
echo UserRole::Editor->value . "\n";

// Van waarde naar case
$role = UserRole::from('admin');
echo $role->name . "\n";

// tryFrom geeft null in plaats van een fout
var_dump(UserRole::tryFrom('banaan'));

$role = UserRole::tryFrom('banaan') ?? UserRole::Member;
echo $role->name . "\n";

// from met een onbekende waarde gooit een ValueError
try {
    UserRole::from('banaan');
} catch (ValueError $error) {
    echo $error->getMessage() . "\n";
}

// cases() geeft alle cases in een array
foreach (UserRole::cases() as $case) {
    echo "$case->name = $case->value\n";
}
