# Linux: opgaven 1

In deze opgaven loop je rond in een oefenmap. Alles daarin mag stuk: draai het script nog een keer en het staat weer zoals het was.

## Klaarzetten

Haal het script op, kijk wat erin staat en voer het uit:

```bash
cd ~
curl -fsSL "https://raw.githubusercontent.com/gglerum/php-lessen/main/Part%204%20(week%2040%20to%2052)/00%20-%20Linux%20basis/example/linux/maak_oefenmap.sh" -o maak_oefenmap.sh
less maak_oefenmap.sh
bash maak_oefenmap.sh
```

Eerst lezen en dan uitvoeren is een goede gewoonte. Je hoeft nog niet alles in het script te begrijpen.

Doe alle opgaven in de terminal, niet in de verkenner of in VS Code.

### Opgave 1: Verkennen

Ga naar `~/oefenmap`. Welke bestanden en mappen staan er? Lees `welkom.txt` en volg de aanwijzing. Waar leidt die je heen?

**Hint:** er zijn bestanden die `ls` niet standaard laat zien.

### Opgave 2: De bibliotheek

Ga naar de map met boeken. Lees van elk boek de inhoud, ook van het boek met een spatie in de naam. Maak daarna een map `romans` naast de map `boeken` en kopieer de twee romans erheen.

**Hint:** gebruik `Tab` om de naam af te maken en kijk wat de terminal ervan maakt.

### Opgave 3: Hernoemen

Geef in `romans` het boek met de spatie een naam zonder spatie en met alleen kleine letters. Controleer dat het origineel in `boeken` nog bestaat.

**Hint:** hernoemen en verplaatsen is hetzelfde commando.

### Opgave 4: Opruimen

In de map `rommel` staan veel tijdelijke bestanden. Gooi alle `.tmp` bestanden weg, maar niet het belangrijke bestand. Laat eerst zien welke bestanden je gaat weggooien.

**Hint:** het sterretje.

### Opgave 5: Van boven naar beneden

Ga naar `archief/2025/kelder`. Ga vanaf daar met één commando naar `bibliotheek/leden`, eerst met een relatief pad en dan met een absoluut pad. Kun je daarna met een kort commando terug naar de kelder?

**Hint:** `..` mag je meer dan één keer in een pad gebruiken.

### Opgave 6: Jezelf redden

Typ `echo "hallo` (met maar één quote) en druk op `Enter`. Open daarna `man cp` en zoek op wat de optie `-i` doet. Open tot slot `vim welkom.txt`. Kom overal weer uit zonder het venster te sluiten.

**Hint:** de tabel "Vastzitten" in de les.
