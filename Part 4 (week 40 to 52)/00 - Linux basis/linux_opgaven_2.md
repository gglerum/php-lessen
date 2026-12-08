# Linux: opgaven 2

Je gaat verder in de oefenmap van [opgaven 1](linux_opgaven_1.md#klaarzetten). Is er te veel veranderd, draai dan `bash ~/maak_oefenmap.sh` opnieuw.

### Opgave 1: De schat

In `~/oefenmap/.geheim` ligt een briefje. Volg de aanwijzingen tot je de schat hebt.

**Hint:** je hebt `grep`, `find` en `chmod` nodig, in die volgorde.

### Opgave 2: Wie klopt er aan?

In `logs/access.log` staat per regel een ip adres, een pagina en een statuscode. Beantwoord elk met één regel commando's:

1. Hoeveel regels heeft het bestand?
2. Hoeveel regels hebben statuscode `404`?
3. Welk ip adres komt het vaakst voor, en hoe vaak?
4. Welke pagina's vroeg dat adres op, en hoe vaak elk?

Wat denk je dat dit adres aan het doen is?

**Hint:** `cut`, `sort` en `uniq -c`, aan elkaar met `|`.

### Opgave 3: Een rapport

Maak met commando's (niet met `nano`) een bestand `rapport.txt` met de datum, en daaronder alle regels met `ERROR` uit `logs/error.log`.

**Hint:** de eerste keer `>`, daarna `>>`.

### Opgave 4: Waar komen de leden vandaan?

Tel met `leden.csv` hoeveel leden er per woonplaats zijn. De kopregel mag niet meetellen.

**Hint:** `tail -n +2` begint bij de tweede regel. Het scheidingsteken is een komma.

### Opgave 5: Een server starten en stoppen

Start in `~/oefenmap` een webserver op de achtergrond op poort `8090`, vraag `welkom.txt` op met `curl`, zoek het PID op en stop de server. Bewijs dat hij gestopt is.

**Hint:** `curl` geeft een duidelijke foutmelding als er niemand luistert.

### Opgave 6: Je eigen script

Schrijf een script `zoek_fouten.sh` dat een logbestand als argument krijgt en print hoeveel regels er `ERROR` in staan. Geef je geen argument of bestaat het bestand niet, dan print het script een duidelijke melding.

**Hint:** zoek op wat `if [ ! -f "$1" ]` doet in bash, en wat `grep -c` teruggeeft.
