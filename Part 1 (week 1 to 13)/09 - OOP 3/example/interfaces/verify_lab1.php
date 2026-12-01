<?php

declare(strict_types=1);

// Controleert de uitvoer in lab/objects.html door dezelfde code echt uit te voeren.
// Run met: php verify_lab1.php (vanuit deze map). Alle regels moeten "ok" zeggen.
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
        '1 Welke add() draait?',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

class ConsoleUserService implements UserAdd
{
    public function add(string $name): void
    {
        echo "Toegevoegd: " . $name . "\n";
    }
}

class ListUserService implements UserAdd
{
    private array $names = [];

    public function add(string $name): void
    {
        $this->names[] = $name;
    }

    public function getNames(): array
    {
        return $this->names;
    }
}

function register(UserAdd $service, string $name): void
{
    $service->add($name);
}

$console = new ConsoleUserService();
$list = new ListUserService();
register($console, "Anna");
register($list, "Bob");
echo count($list->getNames());
CODE,
        [
            'Toegevoegd: Anna',
            '1',
        ],
    ],
    [
        '2 Code verplaatsen naar een nieuwe class',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class OldUserService implements UserAdd, UserRemove
{
    public function add(string $name): void
    {
        echo "OldUserService voegt toe: " . $name . "\n";
    }

    public function remove(string $name): void
    {
        echo "OldUserService verwijdert " . $name . "\n";
    }
}

class UserCreationService implements UserAdd
{
    public function add(string $name): void
    {
        echo "UserCreationService voegt toe: " . $name . "\n";
    }
}

class UserController
{
    public function addUser(UserAdd $service, string $name): void
    {
        $service->add($name);
    }

    public function removeUser(UserRemove $service, string $name): void
    {
        $service->remove($name);
    }
}

$controller = new UserController();
$old = new OldUserService();
$controller->addUser($old, "Anna");
$creation = new UserCreationService();
$controller->addUser($creation, "Bob");
$controller->removeUser($old, "Anna");
CODE,
        [
            'OldUserService voegt toe: Anna',
            'UserCreationService voegt toe: Bob',
            'OldUserService verwijdert Anna',
        ],
    ],
    [
        '3 Eén object, twee interfaces',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class RecordingUserService implements UserAdd, UserRemove
{
    private array $log = [];

    public function add(string $name): void
    {
        $this->log[] = "+" . $name;
    }

    public function remove(string $name): void
    {
        $this->log[] = "-" . $name;
    }

    public function getLog(): array
    {
        return $this->log;
    }
}

function register(UserAdd $service, string $name): void
{
    $service->add($name);
}

function unregister(UserRemove $service, string $name): void
{
    $service->remove($name);
}

$service = new RecordingUserService();
register($service, "Anna");
unregister($service, "Anna");
echo count($service->getLog());
CODE,
        [
            '2',
        ],
    ],
    [
        '4 extends en instanceof',
        <<<'CODE'
interface UserRemove
{
    public function remove(string $name): void;
}

interface UserRestore extends UserRemove
{
    public function restore(string $name): void;
}

class PermanentRemovalService implements UserRemove
{
    public function remove(string $name): void
    {
        echo $name . " is definitief verwijderd\n";
    }
}

class ArchivingRemovalService implements UserRestore
{
    public function remove(string $name): void
    {
        echo $name . " is gearchiveerd\n";
    }

    public function restore(string $name): void
    {
        echo $name . " is teruggezet\n";
    }
}

function undoRemove(UserRemove $service, string $name): void
{
    if (!$service instanceof UserRestore) {
        echo "Terugzetten kan niet\n";
        return;
    }

    $service->restore($name);
}

$permanent = new PermanentRemovalService();
$archive = new ArchivingRemovalService();
undoRemove($permanent, "Anna");
undoRemove($archive, "Bob");
CODE,
        [
            'Terugzetten kan niet',
            'Bob is teruggezet',
        ],
    ],
];

foreach ($scenarios as [$name, $code, $expected]) {
    check($name, runScript($code), $expected);
}
