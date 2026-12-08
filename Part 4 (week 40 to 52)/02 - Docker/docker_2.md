# Dockerfile en Compose

## Vorige keer

Je kunt een bestaande image starten en je code erin zichtbaar maken met `-v`. Maar je collega moet dan precies hetzelfde lange `docker run` commando typen. En de server heeft jouw map niet. Daarom maken we nu een eigen image, met de code erin.

## Een Dockerfile

Een `Dockerfile` is het recept voor een image. In `example/docker/02_dockerfile/`:

```dockerfile
# Begin met een image waar PHP al in zit
FROM php:8.5-cli

# Alles hierna gebeurt in deze map in de image
WORKDIR /app

# Kopieer onze code de image in
COPY public public

# Niet als root draaien
USER www-data

# Wat er gebeurt als de container start
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
```

| Regel | Wanneer | Betekenis |
| --- | --- | --- |
| `FROM` | bouwen | De image waar je op verder bouwt |
| `WORKDIR` | bouwen | De map waarin de volgende regels werken |
| `COPY` | bouwen | Van jouw computer naar de image |
| `RUN` | bouwen | Een commando uitvoeren, bijvoorbeeld iets installeren |
| `USER` | draaien | Onder welke gebruiker de container draait |
| `CMD` | draaien | Het commando bij het starten |

Bouwen en starten:

```bash
docker build -t les-hallo .
docker run -d --name les-hallo -p 127.0.0.1:8080:8000 les-hallo
```

`-t les-hallo` geeft de image een naam. De punt aan het eind is niet per ongeluk: die zegt welke map Docker mag gebruiken bij `COPY`.

Open http://localhost:8080. Pas daarna `public/index.php` aan en ververs de pagina. Er verandert niets: de code in de image is een **kopie**. Je moet opnieuw bouwen en een nieuwe container starten.

Opruimen:

```bash
docker rm -f les-hallo
docker image rm les-hallo
```

## Meer dan één container

Uit [Databases](../../Part%201%20(week%201%20to%2013)/07%20-%20Databases/) weet je dat een applicatie vaak een database nodig heeft. In Docker is dat een **tweede container**. Die twee met de hand starten en verbinden is veel typwerk, daarvoor is er **Docker Compose**: je beschrijft alles in één bestand, `compose.yaml`.

In `example/docker/03_compose/`:

```yaml
name: les-compose

services:
  web:
    build: .
    ports:
      - "127.0.0.1:8080:8000"
    environment:
      DB_HOST: db
      DB_PASSWORD: ${DB_PASSWORD:-secret}
    depends_on:
      db:
        condition: service_healthy

  db:
    image: mariadb:11
    environment:
      MARIADB_ROOT_PASSWORD: ${DB_PASSWORD:-secret}
      MARIADB_DATABASE: library
    volumes:
      - db-data:/var/lib/mysql
    healthcheck:
      test: ["CMD", "healthcheck.sh", "--connect", "--innodb_initialized"]
      interval: 5s
      retries: 20

volumes:
  db-data:
```

Let op:

- Elke `service` wordt een container. `web` bouwen we zelf (`build`), `db` is een kant-en-klare `image`.
- `DB_HOST: db`. Compose zet de containers in een eigen netwerk waarin de servicenaam de hostnaam is. Niet `localhost`, want dat is de container zelf.
- `${DB_PASSWORD:-secret}`: neem de variabele `DB_PASSWORD`, en als die er niet is `secret`. Op een echte server staat het wachtwoord nooit in dit bestand.
- `db` heeft geen `ports`. De database is alleen voor `web` bereikbaar, niet van buiten.
- `healthcheck` en `depends_on`: `web` start pas als de database echt antwoorden kan geven.

De code leest de gegevens uit de omgeving:

```PHP
$host = getenv('DB_HOST');
$password = getenv('DB_PASSWORD');

$pdo = new PDO("mysql:host=$host;dbname=library", 'root', $password);
```

En omdat de standaard PHP image geen MariaDB driver heeft, zet de `Dockerfile` in die map er een regel bij:

```dockerfile
RUN docker-php-ext-install pdo_mysql
```

### De commando's

```bash
docker compose up -d --build   # bouwen en starten
docker compose ps              # wat draait er
docker compose logs -f web     # logs van één service
docker compose exec db mariadb -uroot -psecret library  # de database in
docker compose stop            # stoppen, containers blijven bestaan
docker compose down            # stoppen en containers weggooien
```

Deze commando's werken op de `compose.yaml` in de map waar je staat.

### Waar blijft de data?

Laad http://localhost:8080 een paar keer, doe `docker compose down` en weer `docker compose up -d`. De teller loopt door. De data staat in het volume `db-data`, en dat overleeft de container.

```bash
docker compose down -v
```

LETOP: met `-v` gaan ook de volumes weg. Start je daarna opnieuw, dan staat de teller weer op 1.

## Het eerste echte project: dev-quality-tools

Nu gebruiken we alles in een project dat je echt wilt hebben: [dev-quality-tools](https://github.com/gglerum/dev-quality-tools) controleert jouw eigen code op bugs, lekken en slordigheden. Je hoeft geen enkele tool te installeren, alles zit in containers.

| Container | Wat doet hij | Wanneer draait hij |
| --- | --- | --- |
| `scanner` | Heeft alle tools en controleert je project | Alleen tijdens een scan, daarna is hij weg |
| `sonarqube` | De website waar je de resultaten leest | Op de achtergrond |
| `db` | De database van SonarQube | Op de achtergrond |

Je herkent het vast: een eigen `Dockerfile` (voor de scanner), een `compose.yaml` met services, volumes en healthchecks. Open die twee bestanden en lees ze, je kent nu het grootste deel.

Je hebt ongeveer 4 GB vrij geheugen en 8 GB vrije schijfruimte nodig.

### 1. Ophalen en bouwen

```bash
cd ~/projects
git clone https://github.com/gglerum/dev-quality-tools.git
cd dev-quality-tools
cp .env.example .env
```

Zet in `.env` de regel `PHP_VERSION=8.5` aan (haal de `#` weg en pas het getal aan), zodat de scanner dezelfde PHP versie gebruikt als wij.

```bash
docker compose up -d sonarqube
docker compose build scanner
```

De eerste keer worden er meerdere gigabytes opgehaald, dat duurt even.

### 2. Een token maken

Met een **token** mag de scanner resultaten naar SonarQube sturen.

1. Open http://localhost:9000 (SonarQube heeft een minuut of twee nodig).
2. Log in met `admin` / `admin` en kies een nieuw wachtwoord.
3. Klik rechtsboven op je avatar, **My Account**, **Security**.
4. Maak een token van het type **Global Analysis Token** en kopieer hem. Je ziet hem maar één keer.
5. Zet hem in `.env` achter `SONAR_TOKEN=`.

Een token is een wachtwoord. `.env` staat daarom in `.gitignore`, commit hem nooit.

### 3. Scannen

We scannen het voorbeeld van de [volgende les](../03%20-%20Tools%20in%20CI/): een kleine bibliotheek waar expres van alles mis mee is. Maak er een eigen kopie van met git erin:

```bash
cp -r ~/projects/php-lessen/"Part 4 (week 40 to 52)/03 - Tools in CI/example/ci_tools/library_voor" ~/projects/
cd ~/projects/library_voor
git init
git add .
git commit -m "Start"
```

Vraagt git wie je bent, voer dan de twee `git config` commando's uit die hij voorstelt.

LETOP: de scanner heeft die `git init` nodig. Op een map zonder git stopt hij met een foutmelding van `tar`.

```bash
cd ~/projects/dev-quality-tools
./scan ~/projects/library_voor
```

Aan het eind zie je een samenvatting:

```text
  phpstan         1
  psalm           ok
  zap             skipped
```

- `ok`: de tool vond niets waarop hij faalt.
- Een getal: de tool vond iets, of crashte. Scroll omhoog naar de kop `=== phpstan`.
- `skipped`: de tool past niet bij dit project.

De resultaten staan in SonarQube op http://localhost:9000 en als bestanden in `reports/library_voor/`.

Wil je niet alles draaien, noem dan categorieën of tools:

```bash
./scan ~/projects/library_voor sast secrets
```

### Stoppen

```bash
docker compose stop
```

Je resultaten blijven bewaard. `docker compose down -v` gooit **alles** weg, ook je wachtwoord, token en resultaten.

Meer uitleg en een lijst met problemen staat in de [Docker guide](https://github.com/gglerum/dev-quality-tools/blob/main/docs/docker-guide.md) van het project.

## Samengevat

| Begrip | Vraag die je jezelf stelt | Rode vlag |
| --- | --- | --- |
| `Dockerfile` | Kan iemand anders dit image bouwen? | `FROM ...:latest`, draaien als `root` |
| `compose.yaml` | Welke onderdelen heeft mijn applicatie? | Een lang `docker run` commando in een README |
| `ports` | Moet dit van buiten bereikbaar zijn? | Een database met een open poort |
| `volumes` | Welke data mag niet verdwijnen? | Een database zonder volume |
| `environment` | Wat verschilt per computer? | Wachtwoorden in de code of in de image |

## Voorbeeldbestanden

1. [01_script/hello.php](./example/docker/01_script/hello.php): een script dat je in een kant-en-klare PHP image draait.
2. [02_dockerfile/Dockerfile](./example/docker/02_dockerfile/Dockerfile): een eigen image met een webpagina erin.
3. [03_compose/compose.yaml](./example/docker/03_compose/compose.yaml): een webserver met een MariaDB database.

## Opgaven
[Docker: opgaven 2](docker_opgaven_2.md)
