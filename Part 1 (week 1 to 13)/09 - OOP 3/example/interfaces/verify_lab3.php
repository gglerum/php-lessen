<?php

declare(strict_types=1);

// Controleert de uitvoer in lab/bughunt.html door dezelfde code echt uit te voeren.
// Run met: php verify_lab3.php (vanuit deze map). Alle regels moeten "ok" zeggen.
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
        '1 Na het verhuizen (met de fout)',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserRemove
{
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

class UserController
{
    public function addUser(UserService $service, string $name): void
    {
        $service->add($name);
    }

    public function removeUser(UserRemove $service, string $name): void
    {
        $service->remove($name);
    }
}

$controller = new UserController();
$service = new UserService();
$creation = new UserCreationService();
$controller->removeUser($service, "Anna");
$controller->addUser($creation, "Bob");
CODE,
        [
            'UserService verwijdert Anna',
            'Fatal error: Uncaught TypeError: UserController::addUser(): Argument #1 ($service) must be of type UserService, UserCreationService given',
        ],
    ],
    [
        '1 Na het verhuizen (gecorrigeerd)',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserRemove
{
    public function remove(string $name): void;
}

class UserService implements UserRemove
{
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
$service = new UserService();
$creation = new UserCreationService();
$controller->removeUser($service, "Anna");
$controller->addUser($creation, "Bob");
CODE,
        [
            'UserService verwijdert Anna',
            'UserCreationService voegt toe: Bob',
        ],
    ],
    [
        '2 De method is er toch? (met de fout)',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserUpdate
{
    public function update(string $name): void;
}

class UserService implements UserAdd
{
    public function add(string $name): void
    {
        echo "Toegevoegd: " . $name . "\n";
    }

    public function update(string $name): void
    {
        echo "Aangepast: " . $name . "\n";
    }
}

class UserController
{
    public function addUser(UserAdd $service, string $name): void
    {
        $service->add($name);
    }

    public function updateUser(UserUpdate $service, string $name): void
    {
        $service->update($name);
    }
}

$controller = new UserController();
$service = new UserService();
$controller->addUser($service, "Anna");
$controller->updateUser($service, "Bobby");
CODE,
        [
            'Toegevoegd: Anna',
            'Fatal error: Uncaught TypeError: UserController::updateUser(): Argument #1 ($service) must be of type UserUpdate, UserService given',
        ],
    ],
    [
        '2 De method is er toch? (gecorrigeerd)',
        <<<'CODE'
interface UserAdd
{
    public function add(string $name): void;
}

interface UserUpdate
{
    public function update(string $name): void;
}

class UserService implements UserAdd, UserUpdate
{
    public function add(string $name): void
    {
        echo "Toegevoegd: " . $name . "\n";
    }

    public function update(string $name): void
    {
        echo "Aangepast: " . $name . "\n";
    }
}

class UserController
{
    public function addUser(UserAdd $service, string $name): void
    {
        $service->add($name);
    }

    public function updateUser(UserUpdate $service, string $name): void
    {
        $service->update($name);
    }
}

$controller = new UserController();
$service = new UserService();
$controller->addUser($service, "Anna");
$controller->updateUser($service, "Bobby");
CODE,
        [
            'Toegevoegd: Anna',
            'Aangepast: Bobby',
        ],
    ],
];

foreach ($scenarios as [$name, $code, $expected]) {
    check($name, runScript($code), $expected);
}
