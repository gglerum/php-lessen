# Rondlopen en bestanden

## Waarom de command line?

Je bent gewend om te klikken. Op een server kan dat niet: daar is geen scherm met vensters, alleen een **terminal** waarin je commando's typt. Hetzelfde geldt voor Docker, voor CI en voor veel tools die je als developer gebruikt.

Het voordeel: een commando kun je opschrijven, delen en herhalen. "Klik daar, dan dat menu, dan dat vinkje" kan dat niet.

## Linux openen

Je hebt nog geen Linux? Open **PowerShell** als administrator, typ dit en herstart je computer:

```powershell
wsl --install -d Ubuntu
```

Bij de eerste start kies je een username en een password. Terwijl je het password typt zie je niets, dat hoort zo.

Werkt het niet, kijk dan in de [volgende les](../01%20-%20WSL/wsl.md#als-het-niet-werkt).

Open daarna **Ubuntu** via het startmenu. Alles hieronder typ je daar.

## De prompt

Je ziet zoiets:

```text
anna@laptop:~$
```

| Stukje | Betekenis |
| --- | --- |
| `anna` | Wie je bent |
| `laptop` | Op welke computer |
| `~` | In welke map je staat (`~` is je eigen map) |
| `$` | Typ hier je commando. Zie je `#`, dan ben je `root` |

Kopiëren en plakken gaat in de terminal niet met `Ctrl+C` en `Ctrl+V`, maar met `Ctrl+Shift+C` en `Ctrl+Shift+V`. `Ctrl+C` betekent hier iets anders: stop.

## Hoe een commando eruitziet

```bash
ls -l /etc
```

| Stukje | Naam | Betekenis |
| --- | --- | --- |
| `ls` | commando | Wat wil je doen (list) |
| `-l` | optie | Hoe wil je het (lange lijst) |
| `/etc` | argument | Waarmee |

Ze worden gescheiden door spaties. Korte opties beginnen met `-` en mag je samenvoegen (`-la` is `-l -a`), lange opties beginnen met `--` (`--help`).

## Waar ben ik?

```bash
pwd
```

```text
/home/anna
```

`pwd` (print working directory) vertelt in welke map je staat.

```bash
ls        # wat staat er in deze map
ls -l     # met details
ls -a     # ook verborgen bestanden (die met een punt beginnen)
```

## Paden

Linux heeft geen `C:` schijf. Alles begint bij `/`, de **root** map.

```text
/
├── home
│   └── anna      <- dit is ~
├── etc           <- instellingen
├── usr           <- geïnstalleerde programma's
└── mnt
    └── c         <- je Windows schijf
```

| Teken | Betekenis |
| --- | --- |
| `/` | Het begin van alles, en het scheidingsteken tussen mappen |
| `~` | Jouw eigen map |
| `.` | De map waar je nu bent |
| `..` | Een map omhoog |

Een pad dat met `/` begint is **absoluut**: het werkt overal. Een pad zonder `/` is **relatief**: het hangt af van waar je staat.

```bash
cd /etc           # absoluut
cd ~              # naar huis (alleen cd doet hetzelfde)
mkdir projects    # een map maken
cd projects       # relatief: de map projects hier
cd ..             # een map terug
cd -              # terug naar waar je net was
```

LETOP: Linux is **hoofdlettergevoelig**. `Projects` en `projects` zijn twee verschillende mappen.

### Spaties in namen

Een spatie scheidt argumenten. Dit maakt dus twee mappen:

```bash
mkdir mijn project
```

En dit maakt er een:

```bash
mkdir "mijn project"
```

Gebruik in namen liever geen spaties, maar `-` of `_`.

## Bestanden en mappen

Maak even een plek om te oefenen:

```bash
mkdir -p ~/projects/oefen
cd ~/projects/oefen
```

Met `-p` worden de mappen ertussen ook gemaakt, en is het geen fout als ze al bestaan.

```bash
touch leeg.txt                # een leeg bestand
echo "melk" > lijst.txt       # een bestand met inhoud
cp lijst.txt kopie.txt        # kopiëren
mv kopie.txt boodschappen.txt # hernoemen (of verplaatsen)
mkdir oud
mv boodschappen.txt oud/      # verplaatsen
cp -r oud nog_ouder           # een hele map kopiëren heeft -r nodig
rm leeg.txt                   # bestand weggooien
rm -r nog_ouder               # map weggooien, met alles erin
```

LETOP: `rm` heeft geen prullenbak en vraagt niets. Weg is weg. Kijk daarom eerst met `ls` wat je gaat weggooien, zeker als je een `*` gebruikt.

### Het sterretje

`*` betekent "alles wat past":

```bash
ls *.txt      # alle bestanden die op .txt eindigen
ls l*         # alles wat met een l begint
```

De terminal vult het sterretje in **voordat** het commando start. `rm *.txt` wordt dus `rm lijst.txt ...`. Wil je weten wat er gaat gebeuren, typ dan eerst `ls` met hetzelfde patroon.

## Bestanden lezen en aanpassen

```bash
cat lijst.txt           # alles tonen
less /etc/services      # lange bestanden, bladeren met pijltjes
head -n 5 /etc/services # de eerste 5 regels
tail -n 5 /etc/services # de laatste 5 regels
nano lijst.txt          # aanpassen
```

Uit `less` kom je met `q`. In `less` zoek je door `/` te typen en daarna je zoekwoord.

In `nano` staan de toetsen onderaan. `^` betekent `Ctrl`: opslaan is `Ctrl+O` en daarna `Enter`, afsluiten is `Ctrl+X`.

## Jezelf redden

Dit zijn de belangrijkste dingen van deze les.

| Wat | Hoe |
| --- | --- |
| Een naam afmaken | `Tab`. Twee keer `Tab` toont de mogelijkheden |
| Vorig commando | Pijltje omhoog |
| Zoeken in oude commando's | `Ctrl+R` en typ een stukje |
| Iets stoppen wat blijft draaien | `Ctrl+C` |
| Scherm leegmaken | `clear` of `Ctrl+L` |
| Hulp bij een commando | `ls --help` of `man ls` (sluiten met `q`) |

Typ geen lange namen over. Typ de eerste letters en druk op `Tab`. Gebeurt er niets, dan bestaat het niet of heb je al een tikfout.

### Vastzitten

| Je ziet | Je zit in | Eruit |
| --- | --- | --- |
| `:` onderaan of `(END)` | `less` of `man` | `q` |
| Een scherm met `~` aan de linkerkant | `vim` | `Esc`, dan `:q!` en `Enter` |
| Alleen `>` op een nieuwe regel | Een quote die je niet hebt gesloten | `Ctrl+C` |
| Niets, de cursor staat te knipperen | Een programma dat draait of op invoer wacht | `Ctrl+C` |

## Foutmeldingen lezen

```text
bash: sl: command not found
cat: Lijst.txt: No such file or directory
mkdir: cannot create directory '/test': Permission denied
```

Lees ze. Er staat bijna altijd welk commando, welk bestand en wat er mis is. In deze drie: een tikfout in het commando, een hoofdletter te veel, en een map waar jij niet mag schrijven (daarover meer in de volgende les).

## Samengevat

| Vraag | Commando |
| --- | --- |
| Waar ben ik? | `pwd` |
| Wat staat hier? | `ls -la` |
| Ergens heen | `cd` |
| Maken | `mkdir`, `touch`, `nano` |
| Kopiëren, verplaatsen | `cp`, `mv` |
| Weggooien | `rm`, eerst `ls` |
| Lezen | `cat`, `less`, `head`, `tail` |
| Help | `--help`, `man` |

## Opgaven
[Linux: opgaven 1](linux_opgaven_1.md). Daarna verder met [Zoeken, rechten en processen](linux_2.md).
