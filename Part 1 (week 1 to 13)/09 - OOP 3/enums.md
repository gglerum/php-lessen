# Enums

## Het probleem

Een gebruiker heeft een rol: beheerder, redacteur of lid. Met wat we tot nu toe weten bewaar je dat als string:

```PHP
function canDeleteUsers(string $role): bool
{
    return $role === 'admin';
}

var_dump(canDeleteUsers('admin'));
var_dump(canDeleteUsers('admn'));
var_dump(canDeleteUsers('banaan'));
```

```
bool(true)
bool(false)
bool(false)
```

PHP vindt dit allemaal prima. De typfout `'admn'` en de onzin `'banaan'` komen er gewoon door. Het type `string` zegt niet welke waarden kunnen. Je merkt de fout pas als een beheerder ineens niets meer mag.

## Een enum

Een **enum** is een eigen type met een vaste lijst van waarden:

```PHP
enum UserRole
{
    case Admin;
    case Editor;
    case Member;
}
```

Elke waarde heet een `case`. Je gebruikt hem met `::`:

```PHP
$role = UserRole::Admin;

var_dump($role === UserRole::Admin);
var_dump($role === UserRole::Editor);
echo $role->name . "\n";
```

```
bool(true)
bool(false)
Admin
```

`name` is de naam van de case, als string.

## Een enum als type

Een enum is een type, net als een class of een interface. Nu kan er niets anders meer binnenkomen:

```PHP
function describeRole(UserRole $role): void
{
    echo $role->name . "\n";
}

describeRole('Admin');
```

```
TypeError: describeRole(): Argument #1 ($role) must be of type UserRole, string given
```

Een typfout in de naam van een case valt ook op: `UserRole::Banaan` geeft `Error: Undefined constant UserRole::Banaan`.

## Methods en `match`

Een enum kan methods hebben, net als een class. `$this` is dan de case waarop je de method aanroept. Met `match` (die ken je van Part 1) geef je per case een antwoord:

```PHP
enum UserRole
{
    case Admin;
    case Editor;
    case Member;

    public function label(): string
    {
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
```

```
Beheerder (Admin), mag verwijderen: ja
Lid (Member), mag verwijderen: nee
```

De kennis over rollen staat nu op één plek: in de enum zelf.

LETOP: `match` moet elke case afhandelen. Voeg je later een case toe en vergeet je hem in `label()`, dan krijg je een `UnhandledMatchError`. Dat is prettig: je merkt het meteen. Zet er daarom geen `default` bij.

## Backed enums

Uit een formulier of database komt een string binnen, en je wilt er ook een string in opslaan. Dan geef je elke case een waarde. Achter de naam van de enum zet je het type van die waarden:

```PHP
enum UserRole: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Member = 'member';
}
```

Dit heet een **backed enum**. Van case naar waarde gaat met `value`:

```PHP
echo UserRole::Editor->value . "\n";
```

```
editor
```

Van waarde naar case gaat met `from()` of `tryFrom()`:

```PHP
$role = UserRole::from('admin');
echo $role->name . "\n";

var_dump(UserRole::tryFrom('banaan'));

$role = UserRole::tryFrom('banaan') ?? UserRole::Member;
echo $role->name . "\n";

UserRole::from('banaan');
```

```
Admin
NULL
Member
ValueError: "banaan" is not a valid backing value for enum UserRole
```

- `from()` gebruik je als de waarde goed **moet** zijn. Is dat niet zo, dan krijg je een `ValueError`.
- `tryFrom()` gebruik je voor invoer van buiten, die fout kan zijn. Je krijgt dan `null`. Met `??` kies je een andere waarde.

## `cases()`

Elke enum heeft de static method `cases()`, die alle cases in een array geeft. Handig voor bijvoorbeeld een keuzelijst:

```PHP
foreach (UserRole::cases() as $case) {
    echo "$case->name = $case->value\n";
}
```

```
Admin = admin
Editor = editor
Member = member
```

Voeg je een rol toe aan de enum, dan staat hij vanzelf in de lijst.

## Samengevat

| Begrip | Wat doet het | Let op |
| --- | --- | --- |
| `enum` | Een type met een vaste lijst van waarden | Gebruik het in plaats van losse strings |
| `case` | Eén van die waarden | Vergelijk met `===` |
| `name` | De naam van de case | Elke enum heeft dit |
| Method met `match($this)` | Gedrag per case | Zonder `default` merk je een vergeten case |
| `enum X: string` | Een backed enum, elke case heeft een `value` | |
| `from()` / `tryFrom()` | Van waarde naar case | `ValueError` of `null` bij een onbekende waarde |
| `cases()` | Alle cases in een array | |

## Voorbeeldbestanden

Run ze met `php bestandsnaam.php` vanuit de map `example/enums`.

1. [01_without_enum.php](./example/enums/01_without_enum.php) laat zien wat er misgaat met strings.
2. [02_enum.php](./example/enums/02_enum.php) gebruikt een enum als type, met methods en `match`.
3. [03_backed_enum.php](./example/enums/03_backed_enum.php) laat `value`, `from()`, `tryFrom()` en `cases()` zien.

## Opgaven

In [interfaces_opgaven_1.md](./interfaces_opgaven_1.md) gebruik je enums die al bestaan en schrijf je er zelf een.
