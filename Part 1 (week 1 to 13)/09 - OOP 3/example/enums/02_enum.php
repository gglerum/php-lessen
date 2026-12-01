<?php

declare(strict_types=1);

// Een enum is een type met een vaste lijst van waarden
enum UserRole
{
    case Admin;
    case Editor;
    case Member;

    public function label(): string
    {
        // match moet elke case afhandelen, anders volgt er een UnhandledMatchError
        return match ($this) {
            self::Admin => 'Beheerder',
            self::Editor => 'Redacteur',
            self::Member => 'Lid',
        };
    }

    public function canDeleteUsers(): bool
    {
        return $this === self::Admin;
    }
}

function describeRole(UserRole $role): void
{
    $answer = $role->canDeleteUsers() ? 'ja' : 'nee';
    echo $role->label() . ' (' . $role->name . "), mag verwijderen: $answer\n";
}

describeRole(UserRole::Admin);
describeRole(UserRole::Member);

var_dump(UserRole::Admin === UserRole::Admin);
var_dump(UserRole::Admin === UserRole::Editor);

// Haal de comments weg: een string is geen UserRole (TypeError)
// describeRole('Admin');

// Haal de comments weg: een case die niet bestaat is een Error
// describeRole(UserRole::Banaan);
