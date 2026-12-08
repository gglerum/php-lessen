# Tools in CI

## Vorige keer

Je hebt met `./scan` een project gecontroleerd en een lange lijst gekregen. Nu gaan we kijken wie wat vond, en waarom je dat niet aan een mens kunt overlaten.

## Wat is CI?

**CI** (Continuous Integration) betekent: elke keer dat iemand code pusht, haalt een schone machine die code op, installeert alles, en controleert het. Faalt er iets, dan gaat de wijziging niet door.

Waarom niet gewoon zelf even kijken?

- Je vergeet het, zeker als je haast hebt.
- Op jouw computer werkt het misschien door iets wat alleen bij jou staat.
- Een mens leest geen 20.000 regels bij elke wijziging. Een tool wel.
- Hoe eerder je een fout vindt, hoe goedkoper hij is. In je editor kost hij een minuut, op de server misschien je hele database.

## Ons voorbeeld

In `example/ci_tools/` staan twee versies van een klein bibliotheek systeem:

- `library_voor`: werkt op het eerste gezicht, maar zit vol problemen.
- `library_na`: dezelfde bibliotheek met de problemen opgelost.

Scan ze allebei (zie [Dockerfile en Compose](../02%20-%20Docker/docker_2.md#het-eerste-echte-project-dev-quality-tools) voor het klaarzetten) en leg ze naast elkaar.

## Soorten controles

| Categorie | Vraag | Draait de code? |
| --- | --- | --- |
| **SAST** (Static Application Security Testing) | Staan er fouten of gaten in mijn code? | Nee |
| **SCA** (Software Composition Analysis) | Zijn de packages die ik gebruik veilig? | Nee |
| **Secrets** | Staan er wachtwoorden in git? | Nee |
| **Style en quality** | Is de code leesbaar en netjes? | Nee |
| **Tests** | Doet de code wat hij moet doen? | Ja |
| **DAST** (Dynamic Application Security Testing) | Wat ziet iemand die mijn draaiende site bezoekt? | Ja |
| **Deploy** | Kan dit op de server worden gezet? | Ja |

Dit zijn ze allemaal bij elkaar: waar de naam voor staat, wat het doel is, waarom ze in CI zitten en wat je achter `./scan` typt.

![Infographic van de acht soorten tools in de scanner container](images/scan_tools.svg)

## SAST: de code lezen

### PHPStan

PHPStan leest je code en controleert of alles wat je aanroept ook bestaat en of de types kloppen.

```PHP
if (! $book->isAvailble()) {
    return;
}
```

```text
Call to an undefined method Library\Domain\Book::isAvailble().
```

Zie je de tikfout? PHP zelf merkt hem pas als iemand echt een boek leent. En de tests in `library_voor` komen nooit op die regel.

PHPStan heeft **levels** van 0 tot 10. De scanner begint op 5. In een bestaand project zet je het level stap voor stap hoger.

**Waarom in CI:** een hele groep crashes verdwijnt voordat ze bij een gebruiker aankomen.
**Wat hij niet ziet:** of de uitkomst klopt. `25` waar `50` hoort is voor PHPStan prima.

### Psalm

Psalm doet ongeveer hetzelfde als PHPStan, met andere regels. In de samenvatting staat bij ons:

```text
  psalm           ok
```

Toch ziet Psalm de tikfout ook: kijk in `psalm.sarif`. Hij meldt hem alleen als informatie, omdat de gegenereerde configuratie heel soepel staat (`errorLevel="8"`). Dat is een les op zich: **`ok` betekent niet dat er niets is, maar dat er niets is gevonden dat volgens de instellingen telt.**

### Psalm taint analysis

Hier wordt Psalm interessant. **Taint analysis** volgt gegevens die van de gebruiker komen (`$_GET`, `$_POST`) en kijkt of ze op een gevaarlijke plek uitkomen.

De controller:

```PHP
$term = (string) ($_GET['q'] ?? '');

echo "<h1>Results for $term</h1>";
```

En de repository:

```PHP
$statement = $this->pdo->query("SELECT title, author FROM books WHERE title LIKE '%$title%'");
```

```text
TaintedHtml - Detected tainted HTML
TaintedSql - Detected tainted SQL
```

Dat zijn **XSS** (de bezoeker kan JavaScript in jouw pagina zetten) en **SQL injection** (de bezoeker kan jouw query herschrijven). Let op dat de SQL fout in een ander bestand staat dan de `$_GET`. Psalm volgt de waarde de hele weg.

De oplossing uit `library_na`:

```PHP
echo '<h1>Results for '.htmlspecialchars($term).'</h1>';
```

```PHP
$statement = $this->pdo->prepare('SELECT title, author FROM books WHERE title LIKE :title');
$statement->execute(['title' => "%$title%"]);
```

LETOP: Psalm weet alleen wat `PDO` doet als hij weet dat je `PDO` gebruikt. In `composer.json` staat daarom `"ext-pdo": "*"`. Haal je die regel weg, dan verdwijnt de melding over SQL injection, maar het lek niet.

**Waarom in CI:** dit zijn de lekken waarmee websites echt worden gehackt, en je ziet ze niet door de applicatie gewoon te gebruiken.

### Semgrep

Semgrep zoekt **patronen** in code, met een grote verzameling regels die door anderen worden bijgehouden. Het kan meer talen dan PHP, ook je `Dockerfile`.

```text
php.lang.security.injection.echoed-request.echoed-request
dockerfile.security.missing-user.missing-user
```

Hij ziet de XSS en de container die als `root` draait. De SQL injection mist hij hier. Daarom hebben we meer dan één tool.

**Waarom in CI:** nieuwe regels komen vanzelf mee, dus dezelfde code kan volgende maand wel een melding geven.

### Deptrac

Deptrac controleert de **architectuur**: welke laag mag welke andere laag gebruiken. Dat leg je zelf vast in `deptrac.yaml`:

```yaml
ruleset:
  # Domain mag niets anders kennen
  Domain: []
  Infrastructure: [Domain]
  Http: [Domain, Infrastructure]
```

```text
Library\Domain\LoanService must not depend on Library\Infrastructure\BookRepository (Domain on Infrastructure)
```

Bij [SOLID](../../Part%203%20(week%2027%20to%2039)/03%20-%20SOLID/) en [DDD](../../Part%203%20(week%2027%20to%2039)/07%20-%20Domain%20Driven%20Design/) heb je geleerd waarom de ene laag de andere niet moet kennen. Deptrac zorgt dat die afspraak blijft gelden, ook als jij niet oplet.

**Wat hij niet ziet:** zonder eigen regels mag alles en is hij altijd tevreden.

## SCA: de code van anderen

Het grootste deel van een applicatie heb je niet zelf geschreven: het zit in `vendor/`. In zo'n package kan een lek zitten dat pas na jouw installatie bekend wordt. Zo'n bekend lek heeft een nummer, een **CVE**.

`library_voor` vraagt om precies deze versie:

```json
"twig/twig": "3.14.0"
```

| Tool | Wat doet hij |
| --- | --- |
| `composer audit` | Vergelijkt je `composer.lock` met de lijst van bekende lekken in PHP packages |
| `npm audit` | Hetzelfde voor JavaScript packages (`package-lock.json`) |
| `Trivy` | Hetzelfde voor veel talen, en zoekt ook fouten in configuratie zoals je `Dockerfile` |

Trivy noemt bij ons per lek de ernst en de versie waarin het is opgelost. Ook dit:

```text
DS-0001 MEDIUM  Specify a tag in the 'FROM' statement
DS-0002 HIGH    Specify at least 1 USER command
DS-0026 LOW     Add HEALTHCHECK instruction
```

**Waarom in CI:** een project dat vandaag veilig is, kan volgende week een lek hebben zonder dat iemand een regel code heeft veranderd. Laat de controle daarom niet alleen bij een push draaien, maar ook op een vast tijdstip.

## Secrets: Gitleaks

In `config/mail.php`:

```PHP
'api_key' => 'q7Zr2LmXv9TbKd4WnHs6YpCf3JgAe8Uo',
```

Gitleaks zoekt naar tekst die eruitziet als een sleutel of wachtwoord, en hij zoekt in de **hele git geschiedenis**. De oplossing in `library_na`:

```PHP
'api_key' => getenv('MAIL_API_KEY'),
```

LETOP: de regel weghalen is niet genoeg. Hij staat nog in een oude commit. Een echt geheim dat in git heeft gestaan moet je **vervangen** bij de dienst waar het van is.

**Waarom in CI:** één gepushte sleutel is genoeg. Robots zoeken er de hele dag naar op GitHub.

## Style en quality

| Tool | Wat doet hij | Voorbeeld |
| --- | --- | --- |
| `Pint` | Code style van PHP | spaties, accolades, inspringen |
| `Prettier` | Opmaak van frontend bestanden in `resources/` | quotes, regellengte |
| `ESLint` | Fouten en slechte gewoontes in JavaScript en TypeScript | ongebruikte variabele |
| `tsc` | Typecontrole van TypeScript | een `string` waar een `number` hoort |
| `CSpell` | Spelling | `recieved` |
| `Rector` | Stelt eenvoudiger of moderner PHP voor | zie hieronder |

Rector laat zien wat hij zou veranderen:

```PHP
if ($this->available) {
    return true;
}

return false;
```

wordt:

```PHP
return $this->available;
```

De scanner draait Rector als **dry run**: hij verandert niets, hij meldt alleen.

#### CSpell en Nederlands

CSpell controleert ook Nederlands, met een extra woordenboek. Dat is handig, want onze namen zijn Engels en onze comments Nederlands. Het woordenboek is een npm package, in het project staat het in `package.json`:

```json
{
    "private": true,
    "devDependencies": {
        "@cspell/dict-nl-nl": "^2.4.2"
    }
}
```

En in `cspell.json` zet je het aan:

```json
"language": "en,nl",
"import": ["@cspell/dict-nl-nl/cspell-ext.json"]
```

De scanner ziet de `package.json` en installeert het woordenboek zelf. Daardoor draait nu ook `npm audit`, want er zijn npm packages. Wil je CSpell zonder scanner draaien, dan doe je eerst `npm install`.

Ook met twee woordenboeken kent hij niet alles. Bij `library_voor`:

```text
config/mail.php:9:16 - Unknown word (nepsleutel)
src/Domain/LoanService.php:17:24 - Unknown word (Availble) fix: (Available)
src/Domain/LoanService.php:29:10 - Unknown word (recieved) fix: (received)
```

De laatste twee zijn echte tikfouten. `nepsleutel` is gewoon goed Nederlands. Zulke woorden voeg je toe bij `words`, zoals `nosniff` in `library_na`. Een tool die valse meldingen geeft moet je instellen, anders gaat iedereen hem negeren.

**Waarom in CI:** discussies over spaties verdwijnen uit de code review, en een `diff` laat alleen echte wijzigingen zien.

## Tests

### PHPUnit

PHPUnit draait de tests die jij hebt geschreven en meet de **coverage**: welke regels zijn uitgevoerd.

```PHP
$this->assertGreaterThan(0, $service->lateFee(20));
```

Die test slaagt. De functie wordt uitgevoerd, de coverage ziet er goed uit.

**Waarom in CI:** wat gisteren werkte moet vandaag nog werken.

### Infection

Maar controleert die test ook iets? Dat zoekt **mutation testing** uit. Infection verandert expres kleine dingen in je code (een **mutant**) en kijkt of er dan een test faalt.

```diff
-        return $recievedDays * 25;
+        return $recievedDays * 26;
```

De boete is nu fout en alle tests slagen nog. Die mutant is **escaped**. Bij `library_voor`:

```text
11 mutations were generated:
       2 mutants were killed by Test Framework
       9 covered mutants were not detected
```

In `library_na` testen we de precieze bedragen en de grens van 14 dagen. Dan blijven er 2 van de 18 over. Die twee kun je niet vangen: `<= 14` veranderen in `< 14` geeft voor dag 14 nog steeds `0`. Zo'n mutant heet **equivalent**.

LETOP: in de samenvatting staat bij `infection` ook bij `library_voor` gewoon `ok`, want er is geen minimum ingesteld.

### Vitest

Doet voor JavaScript wat PHPUnit voor PHP doet.

## DAST: ZAP

Alle tools hiervoor lezen bestanden. **OWASP ZAP** bezoekt je **draaiende** applicatie, zoals een browser, en bekijkt wat er terugkomt.

Start de applicatie in een container:

```bash
cd ~/projects/library_voor
docker run -d --name les-web -p 8000:8000 -v "$PWD":/app -w /app php:8.5-cli php -S 0.0.0.0:8000 -t public
```

Hier staat expres geen `127.0.0.1` voor de poort: de scanner komt van buiten, uit zijn eigen container. Daarna:

```bash
cd ~/projects/dev-quality-tools
QUALITY_TOOLS_DAST_TARGET=http://host.docker.internal:8000 ./scan ~/projects/library_voor dast
```

In `reports/library_voor/zap-report.html`:

```text
Content Security Policy (CSP) Header Not Set
Missing Anti-clickjacking Header
X-Content-Type-Options Header Missing
Server Leaks Information via "X-Powered-By" HTTP Response Header
```

Ruim daarna op met `docker rm -f les-web`.

Dit zijn dingen die je in je code niet "fout" ziet staan, omdat het om iets gaat wat er **niet** is. In `public/index.php` van `library_na` staan de headers erbij.

Let op twee dingen:

- ZAP kijkt hier alleen, hij valt niet actief aan. De XSS en SQL injection vindt hij op deze manier niet.
- In de samenvatting staat `zap ok`, ook met deze meldingen. Je moet het rapport openen.

Test alleen applicaties die van jou zijn of waarvoor je toestemming hebt.

## Deploy (alleen Laravel)

| Tool | Wat doet hij |
| --- | --- |
| `migrations` | Draait al je migrations, draait ze terug en nog een keer, op een lege tijdelijke database |
| `deploy-check` | Controleert of `route:cache`, `config:cache` en `view:cache` lukken |

**Waarom in CI:** een kapotte migration ontdek je anders pas op de server, halverwege het bijwerken. Bij Laravel in [Part 2](../../Part%202%20(week%2014%20to%2026)/) heb je gezien wat migrations zijn.

## SonarQube: alles op één plek

Elke tool schrijft zijn eigen rapport. **SonarQube** verzamelt die, doet zelf ook analyses en laat zien hoe je project zich ontwikkelt. De **Quality Gate** is zijn eindoordeel: geslaagd of niet.

LETOP: de standaard Quality Gate kijkt alleen naar **nieuwe** code. Je eerste scan slaagt dus, ook met alle problemen van `library_voor`. Kijk bij **Issues**, niet alleen naar het groene label.

### Welke container doet wat?

![De containers tijdens een scan: scanner, sonarqube en db](images/scan_containers.svg)

Let op drie dingen:

- Niet elke tool heeft een eigen container. Alle tools, ook ZAP, zitten samen in de `scanner`.
- De `scanner` kan je project alleen lezen. Hij werkt op een kopie.
- `scanner` en `sonarqube` vinden elkaar via de **service name** uit `compose.yaml`, net als bij [Compose](../02%20-%20Docker/docker_2.md). Vanuit je browser gebruik je `localhost:9000`.

## Op je computer en in CI

### De pre-commit hook

Installeer je dev-quality-tools als Composer package in een project (zie de [README](https://github.com/gglerum/dev-quality-tools#install-as-a-composer-package)), dan krijg je ook een **git hook**. Bij elke `git commit` repareert hij wat hij zelf kan (Rector, Psalm, Pint, ESLint) en houdt hij de commit tegen bij fouten.

Handig, maar een hook is geen CI: iedereen kan hem overslaan met `git commit --no-verify`, en wie het package niet geïnstalleerd heeft, heeft geen hook.

### GitHub Actions

In GitHub zet je de controle in `.github/workflows/quality.yml` van je project. Dit voorbeeld doet hetzelfde als jij op je computer:

```yaml
name: quality

on:
  push:
  pull_request:
  schedule:
    # Elke maandag, ook als er niets gepusht is
    - cron: "0 6 * * 1"

permissions:
  contents: read

jobs:
  scan:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v4
        with:
          path: app
          # De hele geschiedenis, anders mist Gitleaks oude commits
          fetch-depth: 0

      - uses: actions/checkout@v4
        with:
          repository: gglerum/dev-quality-tools
          path: tools

      - name: Scanner bouwen
        run: docker compose --project-directory tools -f tools/compose.yaml build scanner

      - name: Scannen
        run: ./tools/scan app sast sca secrets tests

      - name: Rapporten bewaren
        # Ook (juist) als de scan faalt
        if: always()
        uses: actions/upload-artifact@v4
        with:
          name: reports
          path: tools/reports/
```

Geeft `./scan` een andere exit code dan 0, dan wordt de workflow rood. Stel je in GitHub in dat een rode workflow niet gemerged mag worden, dan kan niemand er meer omheen.

Het bouwen van de scanner kost elke keer een aantal minuten. In een groot project bouw je de image één keer en bewaar je hem in een **registry**.

### Jenkins of GitHub Actions, samen met SonarQube

**Jenkins** doet hetzelfde werk als GitHub Actions, maar je draait het zelf.

![Dezelfde scan in CI met GitHub Actions of Jenkins, en een SonarQube server](images/scan_in_ci.svg)

| | GitHub Actions | Jenkins |
| --- | --- | --- |
| Waar draait het | Op machines van GitHub | Op je eigen server |
| De stappen staan in | `.github/workflows/quality.yml` | `Jenkinsfile` |
| Het token bewaar je in | **Secrets** van de repository | **Credentials** van Jenkins |
| Uitslag in GitHub | Vanzelf | Met een plugin (GitHub Branch Source) |

In het voorbeeld hierboven staat nog geen SonarQube: zonder `SONAR_TOKEN` draaien de tools wel, maar wordt er niets verstuurd. Wil je dat wel, dan geef je de scan het adres en het token mee:

```yaml
      - name: Scannen
        run: ./tools/scan app sast sca secrets tests
        env:
          SONAR_HOST_URL: ${{ secrets.SONAR_HOST_URL }}
          SONAR_TOKEN: ${{ secrets.SONAR_TOKEN }}
          # Anders heet het project in SonarQube "app", naar de map
          SONAR_PROJECT_KEY: library
```

De scan wacht op de Quality Gate. Faalt die, dan is de exit code niet 0.

LETOP:

- De SonarQube op jouw laptop is voor GitHub niet te bereiken. Je hebt een server nodig die altijd aan staat.
- De gratis versie van SonarQube kent geen branches: elke scan komt in hetzelfde project terecht, ook die van een pull request.
- Draait Jenkins zelf in een container, dan start `./scan` de `scanner` via de Docker van de machine eronder. De mappen moeten daar dan ook bestaan, en toegang tot die Docker is net zo machtig als `root`. Een agent direct op de machine is eenvoudiger.

## Wat tools niet doen

Geen enkele tool weet wat jouw applicatie **moet** doen. Mag een gewone gebruiker boeken van een ander inleveren? Is de boete 25 of 50 cent? Daar heb je tests voor die jij schrijft, en collega's die meekijken. Een groene scan betekent: de bekende, herkenbare fouten zitten er niet in. Niet: het is veilig.

## Samengevat

| Categorie | Vraag die je jezelf stelt | Rode vlag |
| --- | --- | --- |
| SAST | Kan gebruikersinvoer ergens komen waar het code wordt? | `$_GET` in een query of `echo` |
| SCA | Wanneer heb ik mijn packages voor het laatst bekeken? | Een vaste, oude versie |
| Secrets | Staat er iets in git wat een ander niet mag weten? | Een sleutel in een configbestand |
| Style | Gaat de code review over inhoud of over spaties? | Een tool die iedereen negeert |
| Tests | Faalt er een test als ik de code stuk maak? | Hoge coverage, veel escaped mutants |
| DAST | Wat ziet een bezoeker van mijn site? | Geen security headers |
| CI | Kan iemand de controle overslaan? | Alleen een hook, niets op de server |

## Wanneer gebruik je het niet?

Zet niet op dag één alles aan in een bestaand project: je krijgt honderden meldingen en niemand kijkt er meer naar. Begin met wat echt pijn doet (secrets, SAST, SCA) en voeg de rest toe als je die bij kunt houden. En heeft je project geen JavaScript, dan heb je geen ESLint nodig: net als bij [YAGNI](../../Part%203%20(week%2027%20to%2039)/01%20-%20General%20Design%20Principles/) voeg je niets toe voor het geval dat.

## Voorbeeldbestanden

1. [library_voor](./example/ci_tools/library_voor/): de bibliotheek met de ingebouwde problemen.
2. [library_na](./example/ci_tools/library_na/): dezelfde bibliotheek met de problemen opgelost.

## Opgaven
[Tools in CI: opgaven 1](ci_tools_opgaven_1.md)
