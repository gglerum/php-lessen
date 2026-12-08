# Zoeken, rechten en processen

## Vorige keer

Je kunt rondlopen en bestanden maken. Nu komen de dingen die je bij Docker en de scan steeds tegenkomt: iets terugvinden, commando's aan elkaar knopen, rechten en programma's die blijven draaien.

## Zoeken

### In bestanden: grep

```bash
grep "root" /etc/passwd     # regels met root
grep -i "ROOT" /etc/passwd  # hoofdletters maken niet uit
grep -r "PRETTY" /etc 2> /dev/null  # in alle bestanden onder een map
grep -n "root" /etc/passwd  # met regelnummers
```

`2> /dev/null` gooit de foutmeldingen weg (je mag niet overal lezen). `/dev/null` is de prullenbak voor uitvoer.

### Naar bestanden: find

```bash
find ~/projects -name "*.txt"   # bestanden die op .txt eindigen
find ~/projects -type d         # alleen mappen
```

`grep` zoekt **in** bestanden, `find` zoekt **naar** bestanden.

## Uitvoer doorsturen

Maak een klein bestand om mee te werken:

```bash
cd ~/projects/oefen
printf "appel\nbanaan\nappel\nkiwi\nappel\n" > fruit.txt
```

Met `>` gaat de uitvoer naar een bestand in plaats van naar je scherm:

```bash
echo "eerste" > notitie.txt   # maakt of OVERSCHRIJFT
echo "tweede" >> notitie.txt  # plakt erachter
```

LETOP: een `>` te weinig en je bestand is leeg op die ene regel na.

Met `|` (de **pipe**) gaat de uitvoer van het ene commando naar het volgende:

```bash
sort fruit.txt | uniq -c | sort -rn
```

```text
      3 appel
      1 kiwi
      1 banaan
```

Stap voor stap: `sort` zet gelijke regels onder elkaar, `uniq -c` telt ze, `sort -rn` zet het grootste getal bovenaan. Bouw zo'n regel altijd stukje voor stukje op en kijk na elke stap wat eruit komt.

| Commando | Doet |
| --- | --- |
| `wc -l` | Regels tellen |
| `sort` | Sorteren (`-r` andersom, `-n` op getal) |
| `uniq -c` | Gelijke regels onder elkaar tellen |
| `cut -d" " -f1` | Van elke regel het eerste stuk, gescheiden door een spatie |
| `head -n 3` | Alleen de eerste 3 |

## Rechten

```bash
echo 'echo "hallo"' > groet.sh
ls -l groet.sh
```

```text
-rw-r--r-- 1 anna anna 13 Dec  8 10:00 groet.sh
```

Het begin lees je in groepjes van drie:

```text
-   rw-    r--     r--
    eigenaar groep iedereen
```

`r` is lezen, `w` is schrijven, `x` is uitvoeren. Daarna staan de eigenaar en de groep. Bij een map begint de regel met `d`.

Starten lukt nog niet:

```bash
./groet.sh
```

```text
bash: ./groet.sh: Permission denied
```

Het recht `x` ontbreekt. Dat voeg je toe:

```bash
chmod +x groet.sh
./groet.sh
```

```text
hallo
```

Waarom `./`? Linux zoekt een commando alleen in een vaste lijst mappen, niet in de map waar je staat. Met `./` zeg je: dit bestand hier. Je kent het al als `./scan` uit dev-quality-tools.

### root en sudo

`root` is de gebruiker die alles mag. Jij bent dat niet, en dat is goed: een fout kan dan minder stuk maken. Heb je het recht echt nodig, dan zet je `sudo` ervoor:

```bash
sudo apt update
```

LETOP: kopieer geen commando met `sudo` van internet als je niet weet wat het doet.

## Programma's installeren

```bash
sudo apt update          # de lijst met pakketten verversen
sudo apt install tree    # installeren
tree ~/projects          # mappen als boom tonen
sudo apt remove tree     # weer weg
```

## Processen en netwerk

Een programma dat draait heet een **process**. Start een kleine webserver op de achtergrond met Python:

```bash
cd ~/projects/oefen
python3 -m http.server 8090 > server.log 2>&1 &
```

De `&` aan het eind zet hem op de achtergrond, zodat je door kunt typen. Vraag een pagina op met `curl`, een browser zonder scherm:

```bash
curl http://localhost:8090/fruit.txt
```

Welke processen heb jij draaien?

```bash
ps aux | grep http.server
```

Het tweede getal van de regel is het **PID**, het nummer van het process. Daarmee stop je hem:

```bash
kill 12345   # jouw nummer
```

Stuur je iets op de achtergrond in dezelfde terminal, dan mag je ook `kill %1` gebruiken. Draait een programma op de voorgrond, dan is `Ctrl+C` genoeg.

## Variabelen

```bash
naam="Anna"
echo "Hallo $naam"
echo 'Hallo $naam'
```

```text
Hallo Anna
Hallo $naam
```

Net als in PHP: dubbele quotes vullen de variabele in, enkele niet. Let op dat er **geen spaties** rond de `=` staan.

Een paar variabelen bestaan al:

```bash
echo $HOME   # jouw map
echo $USER   # wie je bent
echo $PWD    # waar je bent
```

Met `$( )` gebruik je de uitvoer van een commando:

```bash
echo "Vandaag is het $(date +%A)"
id -u        # jouw gebruikersnummer
```

Bij Docker kom je `"$PWD"` en `"$(id -u)"` weer tegen. Nu weet je dat daar gewoon je huidige map en je gebruikersnummer staan.

## Een eerste script

Typ je steeds dezelfde commando's, zet ze dan in een bestand. Maak met `nano` het bestand `tel.sh`:

```bash
#!/bin/bash
# Telt de bestanden in een map: ./tel.sh <map>
map="$1"
aantal=$(find "$map" -type f | wc -l)
echo "In $map staan $aantal bestanden"
```

```bash
chmod +x tel.sh
./tel.sh ~/projects/oefen
```

De eerste regel (de **shebang**) zegt welk programma het script uitvoert. `$1` is het eerste argument dat je meegeeft. De quotes rond `"$map"` zorgen dat het ook werkt met een spatie in de naam.

## Samengevat

| Vraag | Commando |
| --- | --- |
| Welke regel bevat dit? | `grep` |
| Waar staat dat bestand? | `find` |
| Uitvoer bewaren | `>` (overschrijven), `>>` (erachter) |
| Commando's koppelen | `\|` |
| Mag ik dit uitvoeren? | `ls -l`, `chmod +x` |
| Wat draait er? | `ps aux`, `kill` |
| Reageert de server? | `curl` |

## Wanneer gebruik je het niet?

Je hoeft niet alles op de command line te doen. Code schrijf je prima in VS Code, en een ingewikkeld script schrijf je liever in PHP of Python dan in bash. De terminal is er voor starten, zoeken, controleren en herhalen.

## Opgaven
[Linux: opgaven 2](linux_opgaven_2.md)
