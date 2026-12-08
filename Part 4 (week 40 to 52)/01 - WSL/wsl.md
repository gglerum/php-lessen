# WSL: Linux onder Windows

## Waarom Linux?

Je ontwikkelt op Windows, maar de server waar je applicatie straks op draait is bijna altijd Linux. En de machine die in je CI de tests draait ook. Werk je zelf ook in Linux, dan kom je verschillen tegen op je eigen computer in plaats van op de server.

Een paar van die verschillen:

- In Linux is `Book.php` iets anders dan `book.php`. In Windows niet.
- Windows sluit een regel af met `CRLF`, Linux met `LF`. Een shell script met `CRLF` start niet.
- Veel tools (ook die we in deze lessen gebruiken) zijn voor Linux gemaakt.

**WSL** (Windows Subsystem for Linux) is een echte Linux die binnen Windows draait. Je hoeft niet te dualbooten en je hebt geen aparte virtuele machine met een eigen venster nodig.

## Heb je het al?

Open **PowerShell** en typ:

```powershell
wsl --version
```

Krijg je een lijst met versienummers, dan is WSL geïnstalleerd. Kijk daarna welke Linux distributies je hebt:

```powershell
wsl --list --verbose
```

```text
  NAME      STATE           VERSION
* Ubuntu    Running         2
```

Let op drie dingen:

- `NAME`: welke distributie je hebt. Het sterretje is de standaard.
- `STATE`: `Running` of `Stopped`. `Stopped` is geen probleem, hij start vanzelf als je hem gebruikt.
- `VERSION`: dit moet `2` zijn. WSL 1 kan geen Docker draaien.

Staat er `Ubuntu` met `VERSION 2`, dan kun je door naar [de eerste commando's](#de-eerste-commandos).

## Installeren

Open PowerShell **als administrator** (rechtermuisknop op het startmenu) en typ:

```powershell
wsl --install -d Ubuntu
```

Herstart daarna je computer. Bij de eerste start van Ubuntu kies je een **username** en een **password**.

Let op: dit is een Linux gebruiker, los van je Windows account. Terwijl je het wachtwoord typt zie je niets, ook geen sterretjes. Dat hoort zo.

Heb je al WSL, maar staat je Ubuntu op versie 1:

```powershell
wsl --set-version Ubuntu 2
```

En zorg dat nieuwe distributies meteen versie 2 zijn:

```powershell
wsl --set-default-version 2
```

## De eerste commando's

Open Ubuntu via het startmenu, of typ `wsl` in PowerShell. Alles vanaf hier typ je in **Ubuntu**.

Eerst updaten:

```bash
sudo apt update
sudo apt upgrade
```

`apt` is de package manager van Ubuntu, vergelijkbaar met wat Composer voor PHP packages doet. `sudo` betekent: voer dit uit als administrator. Daarvoor vraagt hij je Linux wachtwoord.

Even rondkijken:

```bash
pwd                      # in welke map sta ik?
ls -la                   # wat staat hier, ook verborgen bestanden
mkdir projects           # map maken
cd projects              # map in
echo "hello" > test.txt  # bestand maken met inhoud
cat test.txt             # inhoud tonen
rm test.txt              # weggooien, zonder prullenbak
cd ~                     # terug naar je home map
```

Let op: `rm` vraagt niets en er is geen prullenbak. Kijk dus goed wat er achter staat.

## Waar zet je je code?

Je hebt nu twee bestandssystemen:

| Pad | Wat is het |
| --- | --- |
| `~` (of `/home/jouwnaam`) | De bestanden van Linux |
| `/mnt/c/...` | Je Windows `C:` schijf, gezien vanuit Linux |

Zet je projecten in `~` en **niet** in `/mnt/c`. Vanuit Linux is `/mnt/c` merkbaar trager, en je krijgt problemen met rechten en regeleindes.

Je kunt vanuit Windows gewoon bij je Linux bestanden: typ in de verkenner `\\wsl.localhost\Ubuntu`. En vanuit Ubuntu open je de huidige map in VS Code met:

```bash
code .
```

Daarvoor heb je in VS Code de extensie **WSL** nodig.

## Als het niet werkt

Bijna alle problemen komen doordat de computer geen virtuele machine kan starten. Controleer dit in volgorde.

### 1. Staat virtualisatie aan?

Open Taakbeheer, tabblad **Prestaties**, kies **CPU**. Rechtsonder staat **Virtualisatie: Ingeschakeld** (of Uitgeschakeld).

Staat het uit, dan moet je het aanzetten in het **BIOS/UEFI**. Hoe je daar komt verschilt per computer (vaak `F2` of `Del` tijdens het opstarten). De instelling heet meestal **Intel VT-x**, **Intel Virtualization Technology** of **SVM Mode** (AMD).

### 2. Staan de Windows onderdelen aan?

WSL 2 heeft twee onderdelen van Windows nodig. In PowerShell als administrator:

```powershell
dism.exe /online /enable-feature /featurename:Microsoft-Windows-Subsystem-Linux /all /norestart
```

```powershell
dism.exe /online /enable-feature /featurename:VirtualMachinePlatform /all /norestart
```

Herstart daarna.

### En Hyper-V dan?

Je leest vaak dat je **Hyper-V** moet aanzetten. Dat is niet nodig. WSL 2 gebruikt alleen het **Virtual Machine Platform**. Windows Home heeft de volledige Hyper-V niet eens, en WSL 2 werkt daar gewoon.

### 3. Start de hypervisor wel mee?

Sommige programma's (oude versies van VirtualBox, sommige anti-cheat software) zetten de hypervisor uit. Controleer in PowerShell als administrator:

```powershell
bcdedit /enum | findstr -i hypervisorlaunchtype
```

Staat daar `Off`, zet hem dan aan en herstart:

```powershell
bcdedit /set hypervisorlaunchtype Auto
```

### Foutmeldingen

| Melding | Oorzaak | Oplossing |
| --- | --- | --- |
| `0x80370102 The virtual machine could not be started because a required feature is not installed` | Virtualisatie of Virtual Machine Platform staat uit | Stap 1, 2 en 3 hierboven |
| `WslRegisterDistribution failed with error 0x8007019e` | Het onderdeel WSL staat uit | Stap 2 |
| `WSL 2 requires an update to its kernel component` | Oude kernel | `wsl --update` |
| `wsl --install` toont alleen de helptekst | WSL staat er al | `wsl --list --online` en dan `wsl --install -d Ubuntu` |
| Installatie blijft op 0% staan | Download via de Microsoft Store lukt niet | `wsl --install --web-download -d Ubuntu` |
| VirtualBox of VMware werkt niet meer, of WSL niet | Twee programma's die virtualisatie willen | Gebruik VirtualBox 6 of nieuwer, of VMware 15.5.5 of nieuwer |

### Opnieuw beginnen

Doet Ubuntu raar, sluit dan alles af en start opnieuw:

```powershell
wsl --shutdown
```

Er bestaat ook `wsl --unregister Ubuntu`. **LETOP:** dat gooit je hele Linux weg, inclusief al je bestanden daarin.

## Meer geheugen geven

WSL gebruikt standaard de helft van je geheugen. In de volgende les draaien we SonarQube, en dat is een zware. Je kunt het instellen in het bestand `.wslconfig` in je Windows gebruikersmap (`C:\Users\jouwnaam\.wslconfig`), dat je zo nodig zelf aanmaakt:

```ini
[wsl2]
memory=8GB
```

Daarna `wsl --shutdown` en Ubuntu opnieuw openen. Controleer in Ubuntu met:

```bash
free -h
```

Heeft je computer 8 GB of minder, geef WSL dan niet alles: Windows moet ook nog leven.

## Samengevat

| Vraag | Commando (PowerShell) |
| --- | --- |
| Heb ik WSL? | `wsl --version` |
| Welke Linux en welke versie? | `wsl --list --verbose` |
| Installeren | `wsl --install -d Ubuntu` |
| Bijwerken | `wsl --update` |
| Herstarten | `wsl --shutdown` |

## Opgaven
[WSL: opgaven 1](wsl_opgaven_1.md)
