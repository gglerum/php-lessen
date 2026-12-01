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
        '1 Een Potion is geen Combatant (met de fout)',
        <<<'CODE'
abstract class Combatant
{
    protected string $name;
    protected int $health;
    protected int $armorRating;

    public function __construct(string $name, int $health, int $armorRating)
    {
        $this->name = $name;
        $this->health = $health;
        $this->armorRating = $armorRating;
    }

    public function takeDamage(int $damage): void
    {
        $this->health = $this->health - max(0, $damage - $this->armorRating);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHealth(): int
    {
        return $this->health;
    }

    abstract public function getAttackDamage(): int;
}

class Player extends Combatant
{
    private int $experiencePoints = 100;

    public function getAttackDamage(): int
    {
        return 10 + intdiv($this->experiencePoints, 10);
    }
}

class Enemy extends Combatant
{
    private int $threatLevel;

    public function __construct(string $name, int $health, int $armorRating, int $threatLevel)
    {
        parent::__construct($name, $health, $armorRating);
        $this->threatLevel = $threatLevel;
    }

    public function getAttackDamage(): int
    {
        return $this->threatLevel * 4;
    }
}

class Potion
{
}

function announce(Combatant $combatant): void
{
    echo $combatant->getName() . " valt aan voor " . $combatant->getAttackDamage() . " schade\n";
}

$enemy = new Enemy("Goblin", 30, 2, 3);
$potion = new Potion();
announce($enemy);
announce($potion);
CODE,
        ['Goblin valt aan voor 12 schade', 'Fatal error: Uncaught TypeError: announce(): Argument #1 ($combatant) must be of type Combatant, Potion given'],
    ],
    [
        '1 Een Potion is geen Combatant (gecorrigeerd)',
        <<<'CODE'
abstract class Combatant
{
    protected string $name;
    protected int $health;
    protected int $armorRating;

    public function __construct(string $name, int $health, int $armorRating)
    {
        $this->name = $name;
        $this->health = $health;
        $this->armorRating = $armorRating;
    }

    public function takeDamage(int $damage): void
    {
        $this->health = $this->health - max(0, $damage - $this->armorRating);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHealth(): int
    {
        return $this->health;
    }

    abstract public function getAttackDamage(): int;
}

class Player extends Combatant
{
    private int $experiencePoints = 100;

    public function getAttackDamage(): int
    {
        return 10 + intdiv($this->experiencePoints, 10);
    }
}

class Enemy extends Combatant
{
    private int $threatLevel;

    public function __construct(string $name, int $health, int $armorRating, int $threatLevel)
    {
        parent::__construct($name, $health, $armorRating);
        $this->threatLevel = $threatLevel;
    }

    public function getAttackDamage(): int
    {
        return $this->threatLevel * 4;
    }
}

function announce(Combatant $combatant): void
{
    echo $combatant->getName() . " valt aan voor " . $combatant->getAttackDamage() . " schade\n";
}

$enemy = new Enemy("Goblin", 30, 2, 3);
$player = new Player("Aragorn", 100, 5);
announce($enemy);
announce($player);
CODE,
        ['Goblin valt aan voor 12 schade', 'Aragorn valt aan voor 20 schade'],
    ],
    [
        '2 getLoot() bestaat niet voor iedereen (met de fout)',
        <<<'CODE'
class Combatant
{
    protected string $name;
    protected int $health;
    protected int $armorRating;

    public function __construct(string $name, int $health, int $armorRating)
    {
        $this->name = $name;
        $this->health = $health;
        $this->armorRating = $armorRating;
    }

    public function getName(): string
    {
        return $this->name;
    }
}

class Player extends Combatant
{
}

class Enemy extends Combatant
{
    private string $loot;

    public function __construct(string $name, int $health, int $armorRating, string $loot)
    {
        parent::__construct($name, $health, $armorRating);
        $this->loot = $loot;
    }

    public function getLoot(): string
    {
        return $this->loot;
    }
}

function showLoot(Combatant $combatant): void
{
    echo $combatant->getName() . " heeft " . $combatant->getLoot() . "\n";
}

$enemy = new Enemy("Goblin", 30, 2, "een dolk");
$player = new Player("Aragorn", 100, 5);
showLoot($enemy);
showLoot($player);
CODE,
        ['Goblin heeft een dolk', 'Fatal error: Uncaught Error: Call to undefined method Player::getLoot()'],
    ],
    [
        '2 getLoot() bestaat niet voor iedereen (gecorrigeerd)',
        <<<'CODE'
class Combatant
{
    protected string $name;
    protected int $health;
    protected int $armorRating;

    public function __construct(string $name, int $health, int $armorRating)
    {
        $this->name = $name;
        $this->health = $health;
        $this->armorRating = $armorRating;
    }

    public function getName(): string
    {
        return $this->name;
    }
}

class Player extends Combatant
{
}

class Enemy extends Combatant
{
    private string $loot;

    public function __construct(string $name, int $health, int $armorRating, string $loot)
    {
        parent::__construct($name, $health, $armorRating);
        $this->loot = $loot;
    }

    public function getLoot(): string
    {
        return $this->loot;
    }
}

function showLoot(Combatant $combatant): void
{
    if ($combatant instanceof Enemy) {
        echo $combatant->getName() . " heeft " . $combatant->getLoot() . "\n";
    } else {
        echo $combatant->getName() . " heeft niets bij zich\n";
    }
}

$enemy = new Enemy("Goblin", 30, 2, "een dolk");
$player = new Player("Aragorn", 100, 5);
showLoot($enemy);
showLoot($player);
CODE,
        ['Goblin heeft een dolk', 'Aragorn heeft niets bij zich'],
    ],
];

foreach ($scenarios as [$name, $code, $expected]) {
    check($name, runScript($code), $expected);
}
