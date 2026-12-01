<?php

declare(strict_types=1);

// Controleert de uitvoer in lab/predict_output.html door dezelfde code echt uit te voeren.
// Run met: php verify_lab2.php (vanuit deze map). Alle regels moeten "ok" zeggen.
// Elk scenario draait in een eigen PHP proces, zodat de classes van de scenario's elkaar niet in de weg zitten.

function runScript(string $code): array
{
    $file = tempnam(sys_get_temp_dir(), 'lab');
    file_put_contents($file, "<?php\n\ndeclare(strict_types=1);\n\n" . $code . "\n");
    $output = shell_exec(escapeshellarg(PHP_BINARY) . ' -d xdebug.mode=off -d log_errors=0 -d display_errors=1 -d html_errors=0 -d error_reporting=-1 ' . escapeshellarg($file) . ' 2>&1');
    unlink($file);

    $lines = [];
    foreach (explode("\n", (string) $output) as $line) {
        // "Warning: tekst in /pad/bestand.php on line 12" wordt "Warning: tekst"
        $line = preg_replace('/ in \S+ on line \d+$/', '', $line);
        // "PHP Fatal error:  Uncaught Error: tekst in /pad:12" wordt "Fatal error: Uncaught Error: tekst"
        $line = preg_replace('/^(PHP )?(Fatal error|Warning):\s+/', '$2: ', $line);
        $line = preg_replace('/ in \S+:\d+$/', '', $line);
        if ($line === '' || str_starts_with($line, 'Stack trace:') || str_starts_with($line, '#') || str_starts_with($line, '  thrown')) {
            continue;
        }
        $lines[] = $line;
    }

    return $lines;
}

function check(string $name, array $actual, array $expected): void
{
    // bij een Fatal error mag de melding langer zijn dan wat het lab laat zien
    $ok = count($actual) === count($expected);
    foreach ($expected as $i => $line) {
        if (!isset($actual[$i]) || !(str_starts_with($actual[$i], $line))) {
            $ok = false;
        }
    }
    echo $ok ? "ok    " : "FOUT  ", $name, $ok ? "" : " (kreeg '" . implode('|', $actual) . "', verwacht '" . implode('|', $expected) . "')", "\n";
}

$scenarios = [
    [
        '1 Eén functie, twee classes',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

function register(UserAdd $service, string $name): void
{
    $service->add($name);
}

register(new UserService(), "Anna");
register(new UserCreationService(), "Bob");
CODE,
        [
            'UserService voegt toe: Anna',
            'UserCreationService voegt toe: Bob',
        ],
    ],
    [
        '2 Een vergeten method',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

class EmptyService implements UserAdd
{
}

echo "klaar\n";
CODE,
        [
            'Fatal error: Class EmptyService contains 1 abstract method and must therefore be declared abstract or implement the remaining method (UserAdd::add)',
        ],
    ],
    [
        '3 Wel de method, niet de interface',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

class SilentService
{
    public function add(string $name): void
    {
        echo "stil toegevoegd\n";
    }
}

function register(UserAdd $service, string $name): void
{
    $service->add($name);
}

register(new SilentService(), "Anna");
CODE,
        [
            'Fatal error: Uncaught TypeError: register(): Argument #1 ($service) must be of type UserAdd, SilentService given',
        ],
    ],
    [
        '4 Een andere signature',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

class IdService implements UserAdd
{
    public function add(int $id): void
    {
        echo $id . "\n";
    }
}
CODE,
        [
            'Fatal error: Declaration of IdService::add(int $id): void must be compatible with UserAdd::add(string $name): void',
        ],
    ],
    [
        '5 Een object van een interface',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

$service = new UserAdd();
$service->add("Anna");
CODE,
        [
            'Fatal error: Uncaught Error: Cannot instantiate interface UserAdd',
        ],
    ],
    [
        '6 Een private method',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

class HiddenService implements UserAdd
{
    private function add(string $name): void
    {
        echo $name . "\n";
    }
}
CODE,
        [
            'Fatal error: Access level to HiddenService::add() must be public (as in class UserAdd)',
        ],
    ],
    [
        '7 instanceof met een interface',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

$services = [new UserService(), new UserCreationService()];

foreach ($services as $service) {
    if ($service instanceof UserRemove) {
        echo "kan verwijderen\n";
    } else {
        echo "kan niet verwijderen\n";
    }
}
CODE,
        [
            'kan verwijderen',
            'kan niet verwijderen',
        ],
    ],
    [
        '8 Een method die niet in de interface staat',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

function cleanUp(UserAdd $service): void
{
    $service->remove("Anna");
}

cleanUp(new UserService());
cleanUp(new UserCreationService());
CODE,
        [
            'UserService verwijdert Anna',
            'Fatal error: Uncaught Error: Call to undefined method UserCreationService::remove()',
        ],
    ],
    [
        '9 Een interface die een interface uitbreidt',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

interface UserRestore extends UserRemove
{
    public function restore(string $name): void;
}

class ArchiveService implements UserRestore
{
    public function remove(string $name): void
    {
        echo "gearchiveerd\n";
    }

    public function restore(string $name): void
    {
        echo "teruggezet\n";
    }
}

function delete(UserRemove $service): void
{
    $service->remove("Anna");
}

function undo(UserRestore $service): void
{
    $service->restore("Anna");
}

delete(new ArchiveService());
undo(new UserService());
CODE,
        [
            'gearchiveerd',
            'Fatal error: Uncaught TypeError: undo(): Argument #1 ($service) must be of type UserRestore, UserService given',
        ],
    ],
    [
        '10 Een abstracte class en een interface',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "UserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "UserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

abstract class LoggingService implements UserAdd
{
    public function log(string $text): void
    {
        echo "log: " . $text . "\n";
    }
}

class CsvService extends LoggingService
{
    public function add(string $name): void
    {
        $this->log("csv " . $name);
    }
}

$service = new CsvService();
$service->add("Anna");

if ($service instanceof UserAdd) {
    echo "is een UserAdd\n";
}
CODE,
        [
            'log: csv Anna',
            'is een UserAdd',
        ],
    ],
];

foreach ($scenarios as [$name, $code, $expected]) {
    check($name, runScript($code), $expected);
}
