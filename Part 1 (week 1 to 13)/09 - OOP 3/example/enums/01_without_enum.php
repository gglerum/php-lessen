<?php

declare(strict_types=1);

function canDeleteUsers(string $role): bool
{
    return $role === 'admin';
}

var_dump(canDeleteUsers('admin'));

// Een typfout: PHP vindt dit prima, het is gewoon een string
var_dump(canDeleteUsers('admn'));

// En ook onzin komt erdoor
var_dump(canDeleteUsers('banaan'));
