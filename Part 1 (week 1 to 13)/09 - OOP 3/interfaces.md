# Interfaces

## Vorige keer

Bij polymorphism hebben we gezien dat een functie met een `Combatant` als parameter elke child aankan: een `Player`, een `Npc` en een `Enemy`. De functie hoeft niet te weten welke soort hij krijgt.

Dat werkt alleen omdat die classes een gemeenschappelijke **parent** hebben. En een class kan maar één parent hebben. Wat als twee classes niets met elkaar te maken hebben, maar toch hetzelfde moeten kunnen? Daarvoor is er de **interface**.

Je hebt al [namespaces](./namespaces.md) nodig bij de voorbeelden van vandaag.

## Ons voorbeeld

We maken gebruikersbeheer: gebruikers toevoegen, aanpassen en verwijderen. Er zijn vier soorten classes, elk in een eigen map en namespace:

| Class | Wat doet hij |
| --- | --- |
| `Models\User` | De gebruiker zelf, met een `id` en een `name` |
| `Repositories\UserRepository` | Bewaart de gebruikers in een array |
| `Services\UserService` | Voert de acties uit: toevoegen (met een welkomstmail), aanpassen en verwijderen |
| `Controllers\UserController` | Krijgt de vraag binnen (bijvoorbeeld uit een formulier) en geeft die door aan de service |

## Zonder interface

Zo ziet de controller er eerst uit:

```PHP
use Frl\Firda\Users\Services\UserService;

class UserController
{
    public function addUser(UserService $userService, array $form): void
    {
        $userService->add($form);
    }

    public function updateUser(UserService $userService, int $id, array $form): void
    {
        $userService->update($id, $form);
    }

    public function removeUser(UserService $userService, int $id): void
    {
        $userService->remove($id);
    }
}
```

En zo gebruiken we hem:

```PHP
$repository = new UserRepository();
$service = new UserService($repository, new MailService());
$controller = new UserController();

$controller->addUser($service, ['name' => 'Anna']);
$controller->addUser($service, ['name' => 'Bob']);
$controller->updateUser($service, 2, ['name' => 'Bobby']);
$controller->removeUser($service, 1);

foreach ($repository->all() as $user) {
    echo "$user->id: $user->name\n";
}
```

```
Welcome Anna
Welcome Bob
2: Bobby
```

Het werkt. Maar kijk naar het type bij de parameters: `UserService $userService`. Alleen een `UserService` (of een child daarvan) past erin. Wil je gebruikers op een andere manier toevoegen, bijvoorbeeld zonder mail of door ze te importeren, dan moet je de controller aanpassen of een child van `UserService` maken die de helft niet gebruikt.

Terwijl `addUser()` eigenlijk maar één ding nodig heeft: **iets met een `add()` method**.

## Met interface

Precies dat kun je opschrijven in een interface:

```PHP
namespace Frl\Firda\Users\Contracts;

interface UserAdd
{
    public function add(array $userProperties): void;
}
```

Een interface lijkt op een class, maar bevat alleen de signature van methods: de naam, de parameters en het return type. Er staat geen code in, zelfs geen `{}`. Het is een **contract**: "wie dit implementeert, heeft deze methods".

Een class belooft zich aan dat contract te houden met `implements`:

```PHP
use Frl\Firda\Users\Contracts\UserAdd;

class UserService implements UserAdd
{
    public function add(array $userProperties): void
    {
        // dezelfde code als eerst
    }

    // update() en remove() blijven staan
}
```

En de controller vraagt nu om het contract in plaats van om de class:

```PHP
use Frl\Firda\Users\Contracts\UserAdd;

class UserController
{
    public function addUser(UserAdd $userService, array $form): void
    {
        $userService->add($form);
    }
}
```

Een interface kun je dus als type gebruiken, net als een class. Elk object van een class die `UserAdd` implementeert past erin, ook van een class die vandaag nog niet bestaat. Dit noemen we **programmeren tegen een interface**: de controller weet wat het object kan, niet wat het is.

Dit is polymorphism zonder gemeenschappelijke parent.

## De regels

```PHP
interface UserAdd
{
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

var_dump(new ConsoleUserService() instanceof UserAdd);
var_dump(new SilentUserService() instanceof UserAdd);
```

```
bool(true)
bool(false)
```

`SilentUserService` heeft precies dezelfde method, maar is geen `UserAdd`. Alleen `implements` telt.

| Wat je doet | Wat PHP zegt |
| --- | --- |
| Een object zonder `implements` meegeven | `TypeError: register(): Argument #1 ($service) must be of type UserAdd, SilentUserService given` |
| `new UserAdd()` | `Error: Cannot instantiate interface UserAdd` |
| Een method uit de interface vergeten | `Fatal error: Class EmptyUserService contains 1 abstract method and must therefore be declared abstract or implement the remaining method (UserAdd::add)` |
| Een andere signature, bijvoorbeeld `add(string $name)` | `Fatal error: Declaration of WrongUserService::add(string $name): void must be compatible with UserAdd::add(array $userProperties): void` |
| De method `private` maken | `Fatal error: Access level to HiddenUserService::add() must be public (as in class UserAdd)` |

Voor de signature gelden dezelfde regels als bij het overschrijven van een method van een parent. Alle methods in een interface zijn `public`: het is de buitenkant van je class. Zie `03_regels.php`.

## Meerdere kleine interfaces

Bij `update()` en `remove()` vraagt de controller nog steeds om de class. We maken daarom nog twee interfaces:

```PHP
interface UserUpdate
{
    public function update(int $userId, array $userProperties): void;
}

interface UserRemove
{
    public function remove(int $userId): void;
}
```

Een class mag zoveel interfaces implementeren als je wilt, gescheiden door een komma:

```PHP
class UserService implements UserAdd, UserUpdate, UserRemove
{
    // add(), update() en remove()
}
```

En elke method van de controller vraagt alleen wat zij nodig heeft:

```PHP
class UserController
{
    public function addUser(UserAdd $userService, array $form): void
    {
        $userService->add($form);
    }

    public function updateUser(UserUpdate $userService, int $id, array $form): void
    {
        $userService->update($id, $form);
    }

    public function removeUser(UserRemove $userService, int $id): void
    {
        $userService->remove($id);
    }
}
```

Er staat nu geen enkele service class meer in de controller. In `index.php` verandert niets: `$service` past op alle drie de plekken, omdat hij alle drie de interfaces implementeert. Eén object, drie manieren om ernaar te kijken.

Waarom niet één grote interface met alle drie de methods? Dat zie je in de volgende stap.

## Code verplaatsen naar een nieuwe class

Na een tijdje valt op dat `UserService` twee dingen doet. Alleen `add()` gebruikt de `MailService`, de andere twee methods niet. En het aanmaken van een gebruiker gaat waarschijnlijk groeien: controleren van de invoer, een wachtwoord, een mail.

We verplaatsen `add()` daarom naar een nieuwe class, die **dezelfde interface** implementeert:

```PHP
class UserCreationService implements UserAdd
{
    private UserRepository $userRepository;

    private MailService $mailService;

    public function __construct(UserRepository $userRepository, MailService $mailService)
    {
        $this->userRepository = $userRepository;
        $this->mailService = $mailService;
    }

    // Deze method is letterlijk verplaatst vanuit UserService
    public function add(array $userProperties): void
    {
        $user = new User($this->userRepository->getNextKey(), $userProperties['name']);

        $this->userRepository->add($user);
        $this->mailService->sendWelcomeMail($user);
    }
}
```

`UserService` wordt kleiner. `add()`, `UserAdd` en de `MailService` zijn weg:

```PHP
class UserService implements UserUpdate, UserRemove
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    // update() en remove() zoals eerst
}
```

In `index.php` kiezen we welk object waarvoor wordt gebruikt:

```PHP
$creation = new UserCreationService($repository, new MailService());
$service = new UserService($repository);
$controller = new UserController();

$controller->addUser($creation, ['name' => 'Anna']);
$controller->addUser($creation, ['name' => 'Bob']);
$controller->updateUser($service, 2, ['name' => 'Bobby']);
$controller->removeUser($service, 1);
```

De uitvoer is precies hetzelfde als eerst. En dit is wat er veranderd is:

| Bestand | Veranderd? |
| --- | --- |
| `Contracts/UserAdd.php` | Nee |
| `Controllers/UserController.php` | Nee |
| `Services/UserCreationService.php` | Nieuw, met de verplaatste `add()` |
| `Services/UserService.php` | `add()`, `UserAdd` en de `MailService` zijn eruit |
| `load.php` | Eén `require_once` erbij |
| `index.php` | Welk object we meegeven aan `addUser()` |

De controller merkt niets van de verhuizing. Hij vroeg om een `UserAdd` en die krijgt hij nog steeds.

### En zonder kleine interfaces?

Had de controller `UserService $userService` gevraagd, dan krijg je na de verhuizing dit (ingekort, zonder de namespaces):

```
TypeError: UserController::addUser(): Argument #1 ($userService) must be of type UserService, UserCreationService given
```

Je had de controller dus moeten aanpassen, en elke andere plek die om een `UserService` vraagt ook.

Had je één grote interface gemaakt:

```PHP
interface UserManagement
{
    public function add(array $userProperties): void;
    public function update(int $userId, array $userProperties): void;
    public function remove(int $userId): void;
}
```

dan had `UserCreationService` ook een `update()` en een `remove()` moeten hebben, terwijl hij daar niets mee doet. Je krijgt dan lege methods, of methods die een fout geven. Met kleine interfaces implementeert een class alleen wat hij echt kan, en kun je onderdelen los van elkaar verplaatsen.

## De repository als interface

De services vragen nog om de class `UserRepository`. Die bewaart alles in een array, dus na het script is alles weg. We willen ook in een JSON bestand kunnen bewaren. Dezelfde stap als hiervoor: eerst het contract.

```PHP
namespace Frl\Firda\Users\Contracts;

use Frl\Firda\Users\Models\User;

interface UserRepository
{
    public function add(User $user): void;

    public function update(int $userId, array $userProperties): void;

    public function remove(int $userId): void;

    /** @return User[] */
    public function all(): array;

    public function getNextKey(): int;
}
```

De naam `UserRepository` is nu van de interface. De oude class noemen we `InMemoryUserRepository` en er komt een tweede bij:

```PHP
class InMemoryUserRepository implements UserRepository
{
    private array $users = [];

    public function add(User $user): void
    {
        $this->users[$user->id] = $user;
    }

    // en de andere methods
}

class JsonUserRepository implements UserRepository
{
    private string $path;

    public function __construct(string $path)
    {
        $this->path = $path;
    }

    public function add(User $user): void
    {
        $names = $this->read();
        $names[$user->id] = $user->name;
        $this->write($names);
    }

    // en de andere methods, met private methods read() en write()
}
```

In de services verandert alleen de `use` bovenaan: `UserRepository` wijst nu naar de interface. Daarna maakt het ze niet meer uit welke repository ze krijgen:

```PHP
// Precies dezelfde stappen, voor welke repository we ook meegeven
function demo(UserRepository $repository): void
{
    echo $repository::class . "\n";

    $creation = new UserCreationService($repository, new MailService());
    $service = new UserService($repository);
    $controller = new UserController();

    $controller->addUser($creation, ['name' => 'Anna']);
    $controller->addUser($creation, ['name' => 'Bob']);
    $controller->updateUser($service, 2, ['name' => 'Bobby']);
    $controller->removeUser($service, 1);

    foreach ($repository->all() as $user) {
        echo "$user->id: $user->name\n";
    }
}

demo(new InMemoryUserRepository());
demo(new JsonUserRepository($path));
```

```
Frl\Firda\Users\Repositories\InMemoryUserRepository
Welcome Anna
Welcome Bob
2: Bobby
Frl\Firda\Users\Repositories\JsonUserRepository
Welcome Anna
Welcome Bob
2: Bobby
```

Voor de services is de repository een **black box**: ze weten wat hij kan, niet hoe. Iemand anders kan morgen een repository met een database schrijven, en jij hoeft niets aan te passen. In de opgaven draai je dit om: het grootste deel is al gebouwd en jij krijgt alleen de interfaces te zien.

## Een interface die een interface uitbreidt

Sommige services kunnen een verwijderde gebruiker terugzetten, andere niet. Zet je `restore()` in `UserRemove`, dan moet elke class die kan verwijderen ook kunnen terugzetten. Beter is een tweede interface die de eerste uitbreidt met `extends`:

```PHP
interface UserRemove
{
    public function remove(int $userId): void;
}

// Wie kan terugzetten, moet ook kunnen verwijderen
interface UserRestore extends UserRemove
{
    public function restore(int $userId): void;
}
```

Een class die `UserRestore` implementeert moet `remove()` én `restore()` hebben, en is ook een `UserRemove`. Een interface mag ook meerdere interfaces uitbreiden.

Met `instanceof` kun je controleren of een object meer kan dan het type belooft. Dat kenden we al van classes, het werkt ook met interfaces:

```PHP
class UserController
{
    // Beide services passen hier: een UserRestore is ook een UserRemove
    public function removeUser(UserRemove $service, int $id): void
    {
        $service->remove($id);
    }

    public function undoRemove(UserRemove $service, int $id): void
    {
        // restore() hoort niet bij UserRemove, dus eerst controleren
        if (!$service instanceof UserRestore) {
            echo "Terugzetten kan niet\n";
            return;
        }

        $service->restore($id);
    }
}

$controller = new UserController();
$services = [new PermanentRemovalService(), new ArchivingRemovalService()];

foreach ($services as $service) {
    echo $service::class . "\n";
    $controller->removeUser($service, 1);
    $controller->undoRemove($service, 1);
}
```

```
PermanentRemovalService
Gebruiker 1 is definitief verwijderd
Terugzetten kan niet
ArchivingRemovalService
Gebruiker 1 is naar het archief verplaatst
Gebruiker 1 is teruggezet
```

LETOP: PHP controleert pas bij het uitvoeren of een method bestaat. Zonder de `if` werkt `restore()` bij de ene service wel en krijg je bij de andere een `Error`. Roep alleen methods aan die bij het type horen, of controleer eerst.

## Interface of abstracte class?

Beide zijn een contract: je kunt ze niet instantiëren en ze dwingen af dat een method bestaat. Het verschil:

| | Abstracte class | Interface |
| --- | --- | --- |
| Code in methods | Mag | Nee, alleen signatures |
| Gewone properties | Mag | Nee |
| Zichtbaarheid van methods | `public` of `protected` bij abstracte methods | Alleen `public` |
| Hoeveel per class | Eén (`extends`) | Meerdere (`implements`) |
| Wat zegt het | "Dit **is** een soort ..." en deelt code | "Dit **kan** ..." |

Ze werken ook samen. Een abstracte class mag een interface implementeren en een deel van de methods aan zijn children overlaten:

```PHP
interface UserExport
{
    public function export(string $name): string;
}

// export() schrijft hij niet zelf, dat moeten de children doen
abstract class FileExport implements UserExport
{
    private string $extension;

    public function __construct(string $extension)
    {
        $this->extension = $extension;
    }

    public function fileName(string $name): string
    {
        return strtolower($name) . '.' . $this->extension;
    }
}

class CsvExport extends FileExport
{
    public function export(string $name): string
    {
        return $this->fileName($name) . " -> name;$name";
    }
}
```

Een class die niets met bestanden te maken heeft kan ook een `UserExport` zijn. Gebruik je `extends` en `implements` samen, dan komt `extends` eerst:

```PHP
class ExportingAuditLog extends AuditLog implements UserExport, Describable
{
    public function export(string $name): string
    {
        return "logboek -> $name is geëxporteerd";
    }
}

function exportUser(UserExport $exporter, string $name): void
{
    echo $exporter->export($name) . "\n";
}

$exporters = [new CsvExport('csv'), new JsonExport('json'), new ExportingAuditLog()];

foreach ($exporters as $exporter) {
    exportUser($exporter, 'Anna');
}
```

```
anna.csv -> name;Anna
anna.json -> {"name":"Anna"}
logboek -> Anna is geëxporteerd
```

Twijfel je? Begin met een interface. Maak er pas een abstracte class bij als meerdere classes echt dezelfde code delen.

## Wat we nu niet behandelen

- **Constanten en properties in interfaces.** Dat kan, maar hebben we nu niet nodig.
- **Intersection types** (`A&B`), waarmee een parameter twee interfaces tegelijk vraagt.
- **Traits**, een manier om code te delen zonder parent.
- **Autoloading**, zodat `load.php` niet meer nodig is.

## Samengevat

| Begrip | Vraag die je stelt | Let op |
| --- | --- | --- |
| `interface` | Wat moet een object kunnen, los van wat het is? | Alleen signatures, alles `public` |
| `implements` | Belooft deze class zich aan het contract te houden? | Dezelfde method hebben is niet genoeg |
| Interface als type | Heeft deze code de class nodig, of alleen de method? | Elke class die de interface implementeert past |
| Kleine interfaces | Moet een class iets implementeren wat hij niet doet? | Dan is de interface te groot |
| Code verplaatsen | Blijft de gebruikende code hetzelfde? | Ja, zolang de nieuwe class dezelfde interface implementeert |
| `interface B extends A` | Is B een A met extra mogelijkheden? | Een B past overal waar een A gevraagd wordt |
| `instanceof` | Kan dit object ook nog iets anders? | Controleer voordat je een extra method aanroept |

## Voorbeeldbestanden

De mappen in `example/interfaces/users` zijn de stappen van hierboven. Run in een map `php index.php`. De losse scripts run je met `php bestandsnaam.php` vanuit `example/interfaces/users`.

1. [02_zonder_interface](./example/interfaces/users/02_zonder_interface/index.php): de controller is getypt op de class `UserService`.
2. [03_regels.php](./example/interfaces/users/03_regels.php): wat mag en niet mag, met de foutmeldingen achter comments.
3. [03_met_interface](./example/interfaces/users/03_met_interface/index.php): de eerste interface, `UserAdd`.
4. [04_meerdere_interfaces](./example/interfaces/users/04_meerdere_interfaces/index.php): drie kleine interfaces op één class.
5. [05_verplaatsen](./example/interfaces/users/05_verplaatsen/index.php): `add()` staat nu in `UserCreationService`. Vergelijk de [controller](./example/interfaces/users/05_verplaatsen/Controllers/UserController.php) met die uit stap 4: die is hetzelfde.
6. [06_repository_interface](./example/interfaces/users/06_repository_interface/index.php): twee repositories achter één interface.
7. [07_extends_instanceof.php](./example/interfaces/users/07_extends_instanceof.php): een interface die een interface uitbreidt.
8. [08_interface_abstract.php](./example/interfaces/users/08_interface_abstract.php): een abstracte class en interfaces samen.

## Labs

Open [index.html](./example/interfaces/lab/index.html) in je browser, je hoeft niets te installeren. Werkt de opmaak niet, start dan `php -S localhost:8090` in de map `example/interfaces/lab`.

1. [objects.html](./example/interfaces/lab/objects.html) is Lab 1. Een step debugger: welke implementatie draait, code verplaatsen naar een nieuwe class, één object met twee interfaces en `instanceof`.
2. [predict_output.html](./example/interfaces/lab/predict_output.html) is Lab 2. Tien scenario's waarbij je eerst voorspelt wat er gebeurt.
3. [bughunt.html](./example/interfaces/lab/bughunt.html) is Lab 3. Twee scripts die iets anders doen dan bedoeld.

Met `php verify_lab1.php` tot en met `php verify_lab3.php` (in de map `example/interfaces`) controleer je dat de antwoorden in de labs kloppen met wat PHP echt doet.

## Opgaven

Lees eerst ook [enums](./enums.md). De opgaven staan in [interfaces_opgaven_1.md](./interfaces_opgaven_1.md).
