# Interfaces, namespaces en enums: opgaven 1

In deze opgaven bouw je een stuk van een webshop. Het grootste deel van die webshop is al gebouwd door een ander team: de catalogus, de voorraad, de betaalprovider en de opslag van bestellingen. Jij krijgt dat als een **black box**. Je weet wat het kan, want daar zijn de `interfaces` voor, maar je weet niet hoe het werkt en dat hoef je ook niet te weten.

Jij schrijft het stuk dat de bestelling afhandelt (`CheckoutService`), een paar meldingen (`Notifier`) en nep-versies van de black box om je code mee te testen.

De regel voor alle opgaven: **je code mag alleen de interfaces kennen, nooit de classes erachter.**

## De opzet

De map `example/interfaces/shop/` is de black box. Maak naast `shop/` een map `opdracht/` voor je eigen werk. Alle scripts in deze opgaven staan in `opdracht/`.

```text
interfaces/
├── shop/          <- black box, van een ander team
│   ├── contracts/ <- de interfaces: dit mag je lezen en gebruiken
│   ├── domain/    <- Product, Order en de enums
│   ├── internal/  <- de echte classes: NIET openen en NIET gebruiken
│   ├── Blackbox.php
│   └── load.php
└── opdracht/      <- jouw werk
```

Autoloading hebben we nog niet behandeld. Met `require __DIR__ . '/../shop/load.php';` laad je alle bestanden van de black box. Je eigen bestanden laad je met de hand in een eigen `opdracht/load.php`, die je in opgave 2 maakt.

### Wat de black box je laat zien

`Blackbox::boot()` geeft een object terug waarmee je de onderdelen opvraagt. Let op de return types: dat zijn allemaal interfaces.

```PHP
$shop = Shop\Blackbox::boot();

$shop->catalog();   // ProductCatalog
$shop->inventory(); // Inventory
$shop->payments();  // PaymentGateway
$shop->orders();    // OrderRepository
```

De interfaces staan in de namespace `Shop\Contracts`:

```PHP
interface ProductCatalog
{
    public function find(string $sku): ?Product;          // null als de sku niet bestaat
    public function byCategory(Category $category): array; // array van Product
}

interface Inventory
{
    public function available(string $sku): int;
    public function reserve(string $sku, int $quantity): bool; // false als er te weinig is
    public function release(string $sku, int $quantity): void;  // zet een reservering terug
}

interface PaymentGateway
{
    public function charge(string $customer, int $amountInCents): PaymentResult;
}

interface RefundableGateway extends PaymentGateway
{
    public function refund(string $customer, int $amountInCents): bool;
}

interface OrderRepository
{
    public function nextId(): int;
    public function save(Order $order): void;
    public function find(int $id): ?Order;
}

interface Notifier
{
    public function send(string $customer, string $message): void;
}
```

`Notifier` wordt niet door de black box geleverd. Die schrijf jij zelf.

In `Shop\Domain` staan de classes `Product` en `Order` (alleen getters, kijk gerust in de bestanden) en de enums:

| Enum | Cases |
| --- | --- |
| `Category` | `Books`, `Games`, `Clothing` (met een `label()` method) |
| `PaymentResult` | `Approved`, `Declined`, `Unavailable` (de provider is niet bereikbaar, er is niets afgeschreven) |
| `OrderStatus` | `Created`, `Paid`, `Cancelled` |

Prijzen zijn altijd in centen (`int`), zodat je geen afrondingsfouten krijgt.

---

### Opgave 1: De catalogus tonen

Schrijf `opdracht/opgave1.php` met een functie `printCatalog` die de hele catalogus toont, per categorie, met prijs en voorraad. De functie krijgt alleen een `ProductCatalog` en een `Inventory` mee. Hij mag dus niet weten waar de producten vandaan komen.

```PHP
<?php

declare(strict_types=1);

require __DIR__ . '/../shop/load.php';

use Shop\Blackbox;
use Shop\Contracts\Inventory;
use Shop\Contracts\ProductCatalog;
use Shop\Domain\Category;

// Prijzen staan in centen, de klant wil euro's zien
function formatPrice(int $cents): string
{
    // jouw code
}

function printCatalog(ProductCatalog $catalog, Inventory $inventory): void
{
    // jouw code
}

$shop = Blackbox::boot();
printCatalog($shop->catalog(), $shop->inventory());
```

De uitvoer moet dit worden:

```text
Boeken
  BOOK-1   PHP voor beginners    € 25,00  (voorraad: 5)
  BOOK-2   Clean Code            € 39,00  (voorraad: 1)
Spellen
  GAME-1   Schaakset             € 45,00  (voorraad: 3)
  GAME-2   Spelcomputer         € 499,00  (voorraad: 2)
Kleding
  SHIRT-1  PHP T-shirt           € 19,99  (voorraad: 0)
```

**Hint:** met `Category::cases()` krijg je alle cases van een enum in een array. `number_format()` en `printf()` helpen met het opmaken. Kijk goed naar de `use` regels bovenaan: die laten zien uit welke namespace elke naam komt.

**Vraag:** welke class staat er achter `$shop->catalog()`? Moet je dat weten om de opgave te maken?

---

### Opgave 2: Een eigen Notifier

Maak `opdracht/ConsoleNotifier.php`. Deze class implementeert de interface `Shop\Contracts\Notifier` en zet een melding op het scherm. Gebruik als namespace `Webshop\Notification`.

Maak ook `opdracht/load.php`, waarin je al je eigen bestanden met `require_once` laadt (na `shop/load.php`). Die laat je vanaf nu in elk script laden.

```PHP
<?php

declare(strict_types=1);

require __DIR__ . '/load.php';

use Shop\Contracts\Notifier;
use Webshop\Notification\ConsoleNotifier;

// Deze functie accepteert elke Notifier
function welcome(Notifier $notifier, string $customer): void
{
    $notifier->send($customer, 'Welkom bij de webshop!');
}

welcome(new ConsoleNotifier(), 'anna');
```

```text
[melding voor anna] Welkom bij de webshop!
```

**Hint:** `implements Notifier` werkt alleen als je alle methods uit de interface met dezelfde signature schrijft. Je namespace en de `use` van de interface zijn twee verschillende dingen.

---

### Opgave 3: De CheckoutService

Nu het echte werk. Maak in de namespace `Webshop\Checkout` twee bestanden:

1. Een enum `CheckoutOutcome` met de cases `Completed`, `OutOfStock`, `PaymentDeclined` en `PaymentUnavailable`, en een method `label(): string` die per case een Nederlandse tekst teruggeeft (gebruik `match`).
2. Een class `CheckoutService`. De `constructor` krijgt een `ProductCatalog`, `Inventory`, `PaymentGateway`, `OrderRepository` en `Notifier`. De class heeft één publieke method:

```PHP
public function checkout(string $customer, array $lines): CheckoutOutcome
```

`$lines` is een array met sku als sleutel en aantal als waarde, bijvoorbeeld `['BOOK-1' => 2, 'GAME-1' => 1]`.

Wat `checkout()` doet:

1. Zoek elk product op en reserveer de voorraad. Is er te weinig voorraad? Zet alles wat je al gereserveerd had terug (`release`), stuur een melding en geef `OutOfStock` terug.
2. Bereken het totaal in centen en laat de `PaymentGateway` het bedrag afschrijven.
3. `Approved`: maak een `Order` met status `Paid`, sla hem op, stuur een melding en geef `Completed` terug.
4. `Declined`: zet de voorraad terug, sla de order op met status `Cancelled`, stuur een melding en geef `PaymentDeclined` terug.
5. `Unavailable`: zet de voorraad terug, sla niets op, stuur een melding en geef `PaymentUnavailable` terug.

Een onbekende sku is een programmeerfout: gooi een `InvalidArgumentException`.

```PHP
<?php

declare(strict_types=1);

require __DIR__ . '/load.php';

use Shop\Blackbox;
use Webshop\Checkout\CheckoutService;
use Webshop\Notification\ConsoleNotifier;

$shop = Blackbox::boot();

// Dit is het enige stuk code dat weet welke implementaties er gebruikt worden
$checkout = new CheckoutService(
    $shop->catalog(),
    $shop->inventory(),
    $shop->payments(),
    $shop->orders(),
    new ConsoleNotifier()
);

$scenarios = [
    ['anna', ['BOOK-1' => 2, 'GAME-1' => 1]],
    ['bob', ['BOOK-1' => 1, 'BOOK-2' => 2]],
    ['fraude', ['GAME-1' => 1]],
    ['offline', ['BOOK-1' => 1]],
];

foreach ($scenarios as [$customer, $lines]) {
    $outcome = $checkout->checkout($customer, $lines);
    echo "$customer: " . $outcome->label() . "\n";
}

// Als de gereserveerde voorraad netjes is teruggezet blijft hier 3 over (5 min de 2 van anna)
echo 'Voorraad BOOK-1: ' . $shop->inventory()->available('BOOK-1') . "\n";
```

De teksten van de meldingen bepaal je zelf. Dit is een mogelijke uitvoer:

```text
[melding voor anna] Bestelling 1001 is betaald
anna: Bestelling geplaatst
[melding voor bob] Clean Code is niet op voorraad
bob: Niet genoeg voorraad
[melding voor fraude] Je betaling is geweigerd
fraude: Betaling geweigerd
[melding voor offline] Betalen lukt nu niet, probeer het later opnieuw
offline: Betaalprovider niet bereikbaar
Voorraad BOOK-1: 3
```

Bob wil één `BOOK-1` en twee `BOOK-2`. Van `BOOK-2` is er maar één. Het eerste boek is dan al gereserveerd en moet dus worden teruggezet. Daarom blijft `BOOK-1` op 3 staan.

**Hint:** de klanten `fraude` en `offline` zijn de manier waarop de black box een geweigerde betaling en een onbereikbare provider nabootst. In `CheckoutService` komt nergens `new` voor, behalve voor `Order`. Staat er een `use` van iets uit `Shop\Internal`? Dan doe je het verkeerd.

---

### Opgave 4: Testen met nep-onderdelen en twee interfaces op één class

Je wilt `CheckoutService` kunnen testen met situaties die de black box niet op commando laat zien. Schrijf daarom zelf een paar nep-onderdelen, in de namespace `Webshop\Testing`:

- `SoldOutInventory implements Inventory`: er is van alles 0 op voorraad (`reserve()` geeft altijd `false`).
- `DecliningGateway implements PaymentGateway`: `charge()` geeft altijd `PaymentResult::Declined`.

Daarnaast maak je zelf een interface in de namespace `Webshop\Contracts`:

```PHP
interface Auditable
{
    /** @return string[] */
    public function entries(): array;
}
```

Maak een class `RecordingNotifier` (namespace `Webshop\Notification`) die **twee interfaces** implementeert: `Notifier` en `Auditable`. In `send()` onthoudt hij elke melding als `"klant: bericht"` in een array, `entries()` geeft die array terug. `CheckoutService` ziet hem als `Notifier`, het testscript ziet hem als `Auditable`. Het is wel hetzelfde object.

```PHP
<?php

declare(strict_types=1);

require __DIR__ . '/load.php';

use Shop\Blackbox;
use Webshop\Checkout\CheckoutService;
use Webshop\Contracts\Auditable;
use Webshop\Notification\RecordingNotifier;
use Webshop\Testing\DecliningGateway;
use Webshop\Testing\SoldOutInventory;

function printEntries(Auditable $auditable): void
{
    foreach ($auditable->entries() as $entry) {
        echo "  $entry\n";
    }
}

$shop = Blackbox::boot();

// Scenario 1: echte catalogus, echte betaling, maar alles is uitverkocht
$notifier = new RecordingNotifier();
$checkout = new CheckoutService($shop->catalog(), new SoldOutInventory(), $shop->payments(), $shop->orders(), $notifier);
echo 'Uitverkocht: ' . $checkout->checkout('anna', ['BOOK-1' => 1])->label() . "\n";
printEntries($notifier);

// Scenario 2: voorraad is er wel, maar de betaling wordt altijd geweigerd
$notifier = new RecordingNotifier();
$checkout = new CheckoutService($shop->catalog(), $shop->inventory(), new DecliningGateway(), $shop->orders(), $notifier);
echo 'Geweigerd: ' . $checkout->checkout('bob', ['GAME-1' => 1])->label() . "\n";
printEntries($notifier);
echo 'Voorraad GAME-1: ' . $shop->inventory()->available('GAME-1') . "\n";
```

```text
Uitverkocht: Niet genoeg voorraad
  anna: PHP voor beginners is niet op voorraad
Geweigerd: Betaling geweigerd
  bob: Je betaling is geweigerd
Voorraad GAME-1: 3
```

**Hint:** een class met meerdere interfaces schrijf je als `implements Notifier, Auditable`. Je hoeft `CheckoutService` hiervoor niet aan te passen: dat is precies de bedoeling. Als dat wel nodig is, wijst `CheckoutService` naar een concrete class.

**Vraag:** waarom is `printEntries(Auditable $auditable)` beter dan `printEntries(RecordingNotifier $notifier)`?

---

### Opgave 5: Annuleren en `instanceof`

Niet elke betaalprovider kan terugbetalen. Daarom is `RefundableGateway` een aparte interface die `PaymentGateway` uitbreidt. De `PaymentGateway` van de black box kan het wel, maar `CheckoutService` weet dat niet, want die is getypt op `PaymentGateway`.

Voeg aan `CheckoutService` een method toe:

```PHP
public function cancelOrder(int $id): bool
```

Zij geeft `true` terug als de bestelling is geannuleerd, en anders `false`. De regels:

- De order moet bestaan en de status `Paid` hebben.
- Controleer met `instanceof` of de `PaymentGateway` ook een `RefundableGateway` is. Zo niet: `false`.
- Betaal terug met `refund()`, zet de voorraad terug, zet de status op `Cancelled`, sla de order op en stuur een melding.

Maak daarnaast `Webshop\Testing\ApprovingGateway implements PaymentGateway`, die altijd `Approved` teruggeeft en niet kan terugbetalen.

```PHP
<?php

declare(strict_types=1);

require __DIR__ . '/load.php';

use Shop\Blackbox;
use Webshop\Checkout\CheckoutService;
use Webshop\Notification\ConsoleNotifier;
use Webshop\Testing\ApprovingGateway;

function yesNo(bool $value): string
{
    return $value ? 'ja' : 'nee';
}

$shop = Blackbox::boot();

// Met de echte provider: die kan terugbetalen
$checkout = new CheckoutService($shop->catalog(), $shop->inventory(), $shop->payments(), $shop->orders(), new ConsoleNotifier());
$checkout->checkout('anna', ['GAME-2' => 1]);
echo 'Voorraad GAME-2: ' . $shop->inventory()->available('GAME-2') . "\n";
echo 'Annuleren 1001: ' . yesNo($checkout->cancelOrder(1001)) . "\n";
echo 'Voorraad GAME-2: ' . $shop->inventory()->available('GAME-2') . "\n";
echo 'Nog een keer: ' . yesNo($checkout->cancelOrder(1001)) . "\n";
echo 'Bestaat niet: ' . yesNo($checkout->cancelOrder(9999)) . "\n";

// Met een provider die niet kan terugbetalen
$checkout = new CheckoutService($shop->catalog(), $shop->inventory(), new ApprovingGateway(), $shop->orders(), new ConsoleNotifier());
$checkout->checkout('bob', ['BOOK-1' => 1]);
echo 'Annuleren 1002: ' . yesNo($checkout->cancelOrder(1002)) . "\n";
```

```text
[melding voor anna] Bestelling 1001 is betaald
Voorraad GAME-2: 1
[melding voor anna] Bestelling 1001 is geannuleerd en terugbetaald
Annuleren 1001: ja
Voorraad GAME-2: 2
Nog een keer: nee
Bestaat niet: nee
[melding voor bob] Bestelling 1002 is betaald
Annuleren 1002: nee
```

**Hint:** `$this->payments instanceof RefundableGateway` is `true` als het object die interface (of een interface die hem uitbreidt) implementeert. Binnen die `if` weet PHP ook dat je `refund()` mag aanroepen.

**Vraag:** waarom zit `refund()` niet gewoon in `PaymentGateway`? Wat zou er met `ApprovingGateway` gebeuren?

---

## Controleer jezelf

- In `CheckoutService` staat geen enkele class uit `Shop\Internal`, en ook geen `new ConsoleNotifier()` of `new StubGateway()`.
- Alleen in je scripts (`opgave3.php` en verder) kies je welke implementaties je gebruikt.
- Je kunt een andere `Notifier` of `Inventory` meegeven zonder dat je `CheckoutService` aanpast.
- Elke class staat in een eigen bestand, met de namespace die bij de map past (`Webshop\Notification`, `Webshop\Checkout`, `Webshop\Testing`, `Webshop\Contracts`).
- Alle methods hebben parameter- en return types.
