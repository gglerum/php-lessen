# Namespaces

## Het probleem

Tot nu toe had elke class een unieke naam. Dat moet ook, want PHP kan geen twee classes met dezelfde naam hebben:

```PHP
class User
{
}

class User
{
}
```

```
Fatal error: Cannot redeclare class User
```

In een klein script los je dat op door een andere naam te kiezen. In een groter project werkt dat niet. Een webshop heeft misschien een `User` die iets koopt en een `User` die de beheerder is. En als je code van iemand anders gebruikt, dan heb je geen invloed op de namen die daar gekozen zijn.

Je kunt alles `ShopUser`, `AdminUser` en `PaymentLibraryUser` gaan noemen, maar daar heeft PHP iets beters voor: een **namespace**.

## `namespace`

Een namespace is een soort map voor namen. Bovenaan het bestand zeg je in welke namespace de code staat:

```PHP
<?php

declare(strict_types=1);

namespace Frl\Firda\Namespaces\Models;

class User
{
    public function describe(): string
    {
        return 'Een gebruiker van de webshop';
    }
}
```

En in een ander bestand:

```PHP
<?php

declare(strict_types=1);

namespace Frl\Firda\Namespaces\Admin;

class User
{
    public function describe(): string
    {
        return 'Een beheerder';
    }
}
```

Beide classes heten `User`, en toch is er geen fout. De volledige naam is namelijk anders: `Frl\Firda\Namespaces\Models\User` en `Frl\Firda\Namespaces\Admin\User`.

Let op:

- De `namespace` regel staat bovenaan het bestand, alleen `declare` mag ervoor.
- Met `\` maak je lagen, net als mappen. De eerste delen zijn meestal de naam van de maker of het bedrijf, zodat niemand anders dezelfde naam kiest.
- De namespace geldt voor het hele bestand. We zetten elke class in een eigen bestand.

## De volledige naam

Buiten de namespace kun je een class gebruiken met zijn volledige naam. Die begint met een `\`:

```PHP
require_once __DIR__ . '/Models/User.php';
require_once __DIR__ . '/Admin/User.php';

$user = new \Frl\Firda\Namespaces\Models\User();
$admin = new \Frl\Firda\Namespaces\Admin\User();

echo $user->describe() . "\n";
echo $admin->describe() . "\n";
echo $user::class . "\n";
echo $admin::class . "\n";
```

```
Een gebruiker van de webshop
Een beheerder
Frl\Firda\Namespaces\Models\User
Frl\Firda\Namespaces\Admin\User
```

`::class` kenden we al: het geeft de naam van de class als string. Nu zie je dat de namespace bij de naam hoort.

## `use` en `as`

Steeds de volledige naam typen is vervelend. Met `use` zeg je bovenaan het bestand welke class je met de korte naam bedoelt. Het lijkt op `from ... import` in Python. Met `as` geef je hem een andere naam, wat nodig is als je er twee met dezelfde naam gebruikt:

```PHP
use Frl\Firda\Namespaces\Admin\User as AdminUser;
use Frl\Firda\Namespaces\Models\User;

$user = new User();
$admin = new AdminUser();

echo $admin::class . "\n";
```

```
Frl\Firda\Namespaces\Admin\User
```

`AdminUser` is alleen een bijnaam in dit bestand. De echte naam van de class blijft hetzelfde.

LETOP: `use` laadt geen bestand. Het zegt alleen welke naam je bedoelt. Het bestand moet je nog steeds zelf laden met `require_once`. Dat is anders dan `import` in Python.

Staan twee classes in **dezelfde** namespace, dan kennen ze elkaar al en heb je geen `use` nodig.

## Classes van PHP zelf

Classes die PHP zelf meelevert, zoals `InvalidArgumentException`, staan niet in een namespace. Zit je zelf in een namespace, dan zoekt PHP een class alleen in die namespace:

```PHP
namespace Frl\Firda\Namespaces;

throw new InvalidArgumentException('Een naam mag niet leeg zijn');
```

```
Error: Class "Frl\Firda\Namespaces\InvalidArgumentException" not found
```

Lees de foutmelding goed: PHP heeft jouw namespace voor de naam geplakt. Haal de class op met `use`, of zet een `\` voor de naam:

```PHP
namespace Frl\Firda\Namespaces;

use InvalidArgumentException;

function checkName(string $name): void
{
    // Functies van PHP, zoals strlen(), vindt PHP vanzelf
    if (strlen($name) === 0) {
        throw new InvalidArgumentException('Een naam mag niet leeg zijn');
    }

    echo "Naam is goed: $name\n";
}
```

Dit geldt voor classes (en dus ook voor interfaces en enums). Functies van PHP, zoals `strlen()`, werken gewoon.

## Mappen en namespaces

PHP verplicht niet dat je mappen en namespaces gelijk lopen, maar iedereen doet het wel. Dan weet je aan de naam waar het bestand staat:

| Volledige naam | Bestand |
| --- | --- |
| `Frl\Firda\Users\Models\User` | `Models/User.php` |
| `Frl\Firda\Users\Contracts\UserAdd` | `Contracts/UserAdd.php` |
| `Frl\Firda\Users\Services\UserService` | `Services/UserService.php` |

Omdat we elk bestand zelf moeten laden, zetten we alle `require_once` regels bij elkaar in een `load.php`. PHP kan dit ook automatisch (autoloading). Dat komt later.

## Samengevat

| Begrip | Wat doet het | Let op |
| --- | --- | --- |
| `namespace` | Zegt in welke "map voor namen" de code van het bestand staat | Bovenaan het bestand |
| `\Frl\...\User` | De volledige naam van een class | Begint met `\` als je hem buiten de namespace gebruikt |
| `use` | Maakt de korte naam bruikbaar | Laadt geen bestand |
| `as` | Geeft een class een andere naam in dit bestand | Nodig bij twee keer dezelfde naam |
| Classes van PHP | Staan niet in een namespace | `use InvalidArgumentException;` of `\InvalidArgumentException` |

## Voorbeeldbestanden

Run ze met `php bestandsnaam.php` vanuit de map `example/namespaces`. De twee classes staan in [Models/User.php](./example/namespaces/Models/User.php) en [Admin/User.php](./example/namespaces/Admin/User.php).

1. [01_full_name.php](./example/namespaces/01_full_name.php) gebruikt beide classes met hun volledige naam.
2. [02_use.php](./example/namespaces/02_use.php) doet hetzelfde met `use` en `as`.
3. [03_global.php](./example/namespaces/03_global.php) gebruikt een class van PHP zelf binnen een namespace.

## Opgaven

Namespaces gebruik je in alle opgaven van [interfaces_opgaven_1.md](./interfaces_opgaven_1.md).
