<?php

declare(strict_types=1);

interface UserAdd
{
    // Alleen de signature: geen body, en altijd public
    public function add(array $userProperties): void;
}

class ConsoleUserService implements UserAdd
{
    public function add(array $userProperties): void
    {
        echo "Toegevoegd: {$userProperties['name']}\n";
    }

    // Meer methods dan de interface vraagt mag altijd
    public function count(): int
    {
        return 1;
    }
}

// Doet toevallig hetzelfde, maar zegt niet dat hij een UserAdd is
class SilentUserService
{
    public function add(array $userProperties): void
    {
    }
}

function register(UserAdd $service, string $name): void
{
    $service->add(['name' => $name]);
}

$service = new ConsoleUserService();
register($service, 'Anna');

var_dump($service instanceof UserAdd);
var_dump(new SilentUserService() instanceof UserAdd);

// Haal de comments hieronder een voor een weg en lees de foutmelding.

// 1. TypeError: SilentUserService heeft geen "implements UserAdd"
// register(new SilentUserService(), 'Bob');

// 2. Error: Cannot instantiate interface UserAdd
// $broken = new UserAdd();

// 3. Fatal error: de method uit de interface ontbreekt
// class EmptyUserService implements UserAdd
// {
// }

// 4. Fatal error: de signature past niet bij die van de interface
// class WrongUserService implements UserAdd
// {
//     public function add(string $name): void
//     {
//     }
// }

// 5. Fatal error: een method uit een interface moet public zijn
// class HiddenUserService implements UserAdd
// {
//     private function add(array $userProperties): void
//     {
//     }
// }
