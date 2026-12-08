# WSL: opgaven 1

In deze opgaven richt je je eigen Linux in. Aan het eind heb je alles klaar staan voor Docker.

### Opgave 1: Wat heb je al?

Zoek uit welke versie van WSL je hebt, welke distributies er staan, welke WSL versie ze gebruiken en of virtualisatie aan staat. Schrijf de antwoorden op. Zorg daarna dat je een Ubuntu met `VERSION 2` hebt.

**Hint:** twee commando's in PowerShell en Taakbeheer.

### Opgave 2: Wie ben ik?

Zoek in Ubuntu uit welke versie van Ubuntu je hebt, onder welke gebruiker je werkt en in welke groepen die gebruiker zit. Kun je `sudo` gebruiken? Waaraan zie je dat?

**Hint:** `cat /etc/os-release` en `id`.

### Opgave 3: PHP in Linux

Installeer PHP in Ubuntu en maak in `~/projects/hello` een script dat de PHP versie en `PHP_OS_FAMILY` print. Draai hetzelfde script ook met PHP onder Windows. Wat is het verschil?

**Hint:** `sudo apt install php-cli`. Een bestand maken kan met `code .` of met `nano hello.php`.

### Opgave 4: Hoofdletters

Maak in `~/projects/hello` de bestanden `book.php` en `Book.php` met verschillende inhoud. Probeer hetzelfde in een map op Windows. Leg in je eigen woorden uit waarom een `require` die op jouw Windows computer werkt op een Linux server kan falen.

**Hint:** kijk met `ls` hoeveel bestanden je hebt.

### Opgave 5: Snelheid

Maak een script dat 2000 kleine bestanden aanmaakt en weer verwijdert, en meet hoe lang dat duurt. Draai het één keer in `~` en één keer in `/mnt/c/Users/jouwnaam/`. Wat betekent de uitkomst voor waar je je projecten zet?

**Hint:** `time php script.php`. Maak de bestanden in een nieuwe lege map die je script zelf aanmaakt, zodat je niets van jezelf weggooit.
