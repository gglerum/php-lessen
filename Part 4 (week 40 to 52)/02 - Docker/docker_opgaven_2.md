# Docker: opgaven 2

Nu stop je je eigen werk in containers.

### Opgave 1: Een image voor Galgje

Neem je eigen Galgje (de console versie) en schrijf er een `Dockerfile` voor. Het spel moet te spelen zijn met `docker run`, zonder volume.

**Hint:** een spel dat invoer vraagt start je met `-it`.

### Opgave 2: Wat zit er niet in?

Zorg dat de map `.git`, een `.env` bestand en de map `vendor` niet in je image terechtkomen. Bewijs met een commando in de container dat ze er niet in zitten. Waarom is dit ook een security maatregel?

**Hint:** zoek op wat een `.dockerignore` bestand doet.

### Opgave 3: Je bibliotheek met database

Maak een `compose.yaml` voor je bibliotheek systeem met database: een service voor PHP en een service voor MariaDB. De gegevens van de database komen uit environment variabelen. Na `docker compose down` en `up` moeten je boeken er nog zijn.

**Hint:** begin met het voorbeeld `03_compose`.

### Opgave 4: Wachtwoord uit het bestand

Zorg dat er nergens in je `compose.yaml` of code een wachtwoord staat, ook niet als standaardwaarde. Start je zonder wachtwoord, dan moet Compose met een duidelijke melding stoppen.

**Hint:** Compose leest een `.env` bestand naast de `compose.yaml`. Zoek op wat `${DB_PASSWORD:?...}` doet.

### Opgave 5: Scan je eigen project

Scan je bibliotheek met dev-quality-tools. Kies drie vondsten en schrijf per vondst op: welke tool het vond, wat er mis is in je eigen woorden en of je het een echt probleem vindt.

**Hint:** begin met `./scan <map> secrets sast`. Je project moet een git repository zijn.
