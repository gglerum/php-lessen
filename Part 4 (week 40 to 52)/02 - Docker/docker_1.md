# Docker vanaf de command line

## Vorige keer

Je hebt nu een Linux onder Windows. Daar kun je met `apt` PHP in installeren. Maar stel je hebt twee projecten: het ene wil PHP 8.2 en het andere PHP 8.5. En je klasgenoot heeft weer een andere versie. "Bij mij werkt het" is dan geen grap meer.

**Docker** lost dat op: je stopt de software die een project nodig heeft in een eigen doos, een **container**. Die doos gedraagt zich op elke computer hetzelfde.

## Twee woorden: image en container

| Woord | Wat is het | Vergelijk met |
| --- | --- | --- |
| `image` | Een kant-en-klaar pakket: Linux bestanden, PHP en eventueel jouw code | Een `class` |
| `container` | Een draaiende kopie van een image | Een `object` |

Van één image kun je zoveel containers starten als je wilt. Gooi je een container weg, dan blijft de image bestaan.

## Installeren

Alles in deze les typ je in **Ubuntu**, niet in PowerShell.

Kijk eerst of je het al hebt:

```bash
docker --version
docker compose version
```

Krijg je twee versienummers, ga dan door naar [je eerste container](#je-eerste-container). Heb je **Docker Desktop** op Windows staan, verwijder dat dan of zet de WSL integratie voor Ubuntu uit. Anders zitten ze elkaar in de weg.

We installeren **Docker Engine** rechtstreeks in Ubuntu. Dit zijn de stappen uit de [officiële instructie](https://docs.docker.com/engine/install/ubuntu/):

```bash
# De sleutel van Docker toevoegen, zodat apt kan controleren dat de pakketten echt van Docker zijn
sudo apt update
sudo apt install ca-certificates curl
sudo install -m 0755 -d /etc/apt/keyrings
sudo curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
sudo chmod a+r /etc/apt/keyrings/docker.asc

# De package bron van Docker toevoegen
sudo tee /etc/apt/sources.list.d/docker.sources <<EOF
Types: deb
URIs: https://download.docker.com/linux/ubuntu
Suites: $(. /etc/os-release && echo "${UBUNTU_CODENAME:-$VERSION_CODENAME}")
Components: stable
Architectures: $(dpkg --print-architecture)
Signed-By: /etc/apt/keyrings/docker.asc
EOF

# Installeren
sudo apt update
sudo apt install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
```

### Zonder sudo

Nu moet je nog voor elk commando `sudo` typen. Voeg jezelf toe aan de groep `docker`:

```bash
sudo usermod -aG docker $USER
```

Sluit Ubuntu, typ in PowerShell `wsl --shutdown` en open Ubuntu weer.

LETOP: wie in de groep `docker` zit, kan op dat Linux systeem alles, net als met `sudo`.

## Je eerste container

```bash
docker run hello-world
```

Lees wat er gebeurt. Docker had de image nog niet, haalt hem op van **Docker Hub** (een soort Packagist voor images), start er een container van en die print een tekst.

## PHP zonder PHP te installeren

Haal eerst de lessen op, dan heb je de voorbeelden:

```bash
mkdir -p ~/projects
cd ~/projects
git clone https://github.com/gglerum/php-lessen.git
cd "php-lessen/Part 4 (week 40 to 52)/02 - Docker/example/docker/01_script"
```

In die map staat `hello.php`:

```PHP
echo 'PHP '.PHP_VERSION.' op '.PHP_OS_FAMILY."\n";
echo 'Gebruiker id: '.posix_geteuid()."\n";
```

En zo draai je hem met PHP 8.5, ook als je geen PHP geïnstalleerd hebt:

```bash
docker run --rm -v "$PWD":/app -w /app php:8.5-cli php hello.php
```

```text
PHP 8.5.13 op Linux
Gebruiker id: 0
```

Het laatste versienummer kan bij jou hoger zijn. Het commando in stukjes:

| Stukje | Betekenis |
| --- | --- |
| `docker run` | Start een nieuwe container |
| `--rm` | Gooi de container weg als hij klaar is |
| `-v "$PWD":/app` | Maak de huidige map zichtbaar als `/app` in de container (een **volume**, hier ook wel `bind mount`) |
| `-w /app` | Werk vanuit die map |
| `php:8.5-cli` | De image: naam `php`, **tag** `8.5-cli` |
| `php hello.php` | Het commando dat in de container draait |

### Wie ben je in de container?

Gebruiker id `0` is `root`, de administrator. Bestanden die zo'n container in jouw map maakt zijn van `root`, en dan kun je ze zelf niet meer aanpassen. Met `--user` draai je de container als jezelf:

```bash
docker run --rm --user "$(id -u):$(id -g)" -v "$PWD":/app -w /app php:8.5-cli php hello.php
```

```text
PHP 8.5.13 op Linux
Gebruiker id: 1000
```

## Een container die blijft draaien

Een webserver stopt niet vanzelf. Die start je op de achtergrond:

```bash
docker run -d --name les-web -p 127.0.0.1:8080:8000 -v "$PWD":/app -w /app php:8.5-cli php -S 0.0.0.0:8000
```

Nieuw hier:

- `-d`: op de achtergrond (detached).
- `--name les-web`: een naam, anders verzint Docker er een.
- `-p 127.0.0.1:8080:8000`: poort `8080` van jouw computer gaat naar poort `8000` in de container. Links is buiten, rechts is binnen. Door `127.0.0.1` kan alleen jouw eigen computer erbij.
- `php -S 0.0.0.0:8000`: binnen de container moet PHP op `0.0.0.0` luisteren. Met `localhost` hoort hij alleen zichzelf.

Open http://localhost:8080/hello.php in je browser.

## Kijken en opruimen

```bash
docker ps                   # welke containers draaien
docker ps -a                # ook de gestopte
docker logs les-web         # wat heeft de container geprint
docker logs -f les-web      # blijven volgen, stoppen met Ctrl+C
docker exec les-web ls /app # een commando uitvoeren in de draaiende container
docker exec -it les-web bash # een terminal in de container, verlaten met exit
docker stop les-web         # stoppen
docker start les-web        # weer starten
docker rm les-web           # weggooien (eerst stoppen)
```

En voor images:

```bash
docker image ls             # welke images heb ik
docker pull php:8.5-cli     # ophalen of bijwerken
docker image rm hello-world # weggooien
docker system df            # hoeveel schijfruimte gebruikt Docker
```

LETOP: op internet zie je vaak `docker system prune -a` of `docker volume prune`. Die gooien in één keer alles weg wat niet in gebruik is, ook van je andere projecten. Gooi liever op naam weg.

## Als het niet werkt

| Melding | Oorzaak | Oplossing |
| --- | --- | --- |
| `Cannot connect to the Docker daemon` | De Docker service draait niet | `sudo systemctl start docker` |
| `System has not been booted with systemd` | systemd staat uit in WSL | Zet in `/etc/wsl.conf` de regels `[boot]` en `systemd=true`, daarna `wsl --shutdown` in PowerShell |
| `permission denied` bij de Docker socket | Je zit niet in de groep `docker` | Zie [zonder sudo](#zonder-sudo), inclusief de herstart |
| `port is already allocated` | Een andere container of programma gebruikt die poort al | `docker ps` om te zien wie, of neem een andere poort: `-p 127.0.0.1:8081:8000` |
| `The container name "/les-web" is already in use` | De oude container bestaat nog | `docker rm les-web` |

## Samengevat

| Wat | Commando | Vraag die je jezelf stelt |
| --- | --- | --- |
| Starten | `docker run` | Moet hij blijven draaien (`-d`) of mag hij weg (`--rm`)? |
| Bestanden delen | `-v` | Welke map mag de container zien? |
| Bereikbaar maken | `-p buiten:binnen` | Wie mag erbij? |
| Kijken | `docker ps`, `docker logs` | Draait hij nog, en wat zegt hij? |
| Opruimen | `docker stop`, `docker rm` | Is dit echt van mij? |

## Wanneer gebruik je het niet?

Voor een scriptje van tien regels dat alleen jij draait heb je geen Docker nodig. Het gaat lonen als een project specifieke versies of meerdere onderdelen nodig heeft, of als anderen het ook moeten kunnen draaien.

## Opgaven
[Docker: opgaven 1](docker_opgaven_1.md). Daarna verder met [Dockerfile en Compose](docker_2.md).
