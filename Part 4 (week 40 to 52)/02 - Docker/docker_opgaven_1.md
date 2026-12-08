# Docker: opgaven 1

In deze opgaven draai je code en servers in containers, zonder iets in Ubuntu te installeren. Geef je containers namen die met `opg-` beginnen, zodat je weet wat je later mag weggooien.

### Opgave 1: Een andere versie

Schrijf een script `versie.php` dat de PHP versie print en dat de functie `array_first()` gebruikt, die nieuw is in PHP 8.5. Draai het met een PHP 8.5 image en met een PHP 8.4 image. Leg uit wat je ziet.

**Hint:** alleen de tag van de image verandert.

### Opgave 2: Van wie is dit bestand?

Laat een script in een container een bestand `uitvoer.txt` schrijven in je eigen map. Bekijk met `ls -l` wie de eigenaar is. Zorg daarna dat het bestand van jou is.

**Hint:** `--user`. Een bestand van `root` verwijder je met `sudo rm`.

### Opgave 3: Een webserver met jouw pagina

Start een container met de image `nginx:alpine` die een eigen `index.html` toont op poort `8082` van je computer. Pas het bestand aan en ververs de browser. Zoek in de logs de regel van jouw bezoek op.

**Hint:** de map met webpagina's in die image is `/usr/share/nginx/html`.

### Opgave 4: Binnen kijken

Open een terminal in de container van opgave 3. Zoek uit welke Linux distributie het is, welke processen er draaien en of PHP aanwezig is. Pas in de container het bestand `index.html` aan **zonder** volume (start daarvoor een tweede container), gooi de container weg en start hem opnieuw. Waar is je wijziging?

**Hint:** in Alpine heet de shell `sh`.

### Opgave 5: Poort bezet

Start twee containers op dezelfde poort. Lees de foutmelding, zoek met één commando op wie de poort al gebruikt en los het op zonder de eerste container te stoppen.

**Hint:** `docker ps -a` laat ook de container zien die niet kon starten. Die moet je nog weggooien.
