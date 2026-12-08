# Tools in CI: opgaven 1

In deze opgaven lees je rapporten, repareer je zelf en zet je de controle in GitHub. Werk met je eigen kopie van het materiaal, als git repository.

### Opgave 1: Wie vond wat?

Dit is een klein script voor de reserveringen van een sportzaal. Zet het in `~/projects/gym/src/booking.php`, maak er een git repository van en scan met `sast`. Voorspel **eerst** welke problemen er gevonden worden en door welke tool. Vergelijk daarna.

```PHP
<?php

declare(strict_types=1);

function bookings(PDO $pdo): array
{
    $member = (string) ($_GET['member'] ?? '');
    echo "<h2>Bookings of $member</h2>";

    return $pdo->query("SELECT * FROM bookings WHERE member = '$member'")->fetchAll();
}

function price(int $hours): int
{
    return $hours * "tien";
}
```

**Hint:** maak ook een `composer.json` met `{"require": {"ext-pdo": "*"}}`. Wat verandert er als je die weglaat?

### Opgave 2: Repareren

Los alle meldingen van `sast` bij je sportzaal op. Het script moet daarna hetzelfde blijven doen. Een melding wegfilteren of een tool uitzetten telt niet.

**Hint:** scan na elke reparatie alleen de tool die je aan het oplossen bent, dat is sneller.

### Opgave 3: Het geheim dat blijft

Haal in je kopie van `library_voor` de sleutel uit `config/mail.php`, commit en scan met `secrets`. Leg uit wat je ziet. Wat zou je doen als dit een echte sleutel was van je werk? Schrijf de stappen in de juiste volgorde op.

**Hint:** bekijk in het rapport de commit die genoemd wordt, met `git show`.

### Opgave 4: Betere tests

Voeg aan `library_na` een korting toe: leden jonger dan 18 betalen de helft van de boete. Schrijf er tests bij tot Infection bij jouw nieuwe regels geen escaped mutant meer vindt die je kunt vangen. Leg van elke overgebleven mutant uit waarom hij equivalent is.

**Hint:** `./scan <map> tests`. Test precies op de grens: 17 en 18 jaar.

### Opgave 5: Je eigen CI

Zet de workflow uit de les in een eigen project op GitHub. Laat hem eerst expres falen met een pull request waarin een lek zit, en daarna slagen. Zet in de instellingen van je repository dat een pull request met een rode workflow niet gemerged mag worden.

**Hint:** gebruik een nep-geheim, nooit een echt. De instelling heet **branch protection** of **rulesets**.

### Opgave 6: Welke tool voor welk probleem?

Noem voor elk van deze problemen de tool uit de les die het vindt, of leg uit waarom geen enkele tool het vindt:

1. Een package dat je gebruikt blijkt een lek te hebben.
2. Een controller gebruikt direct een class uit de database laag, terwijl dat niet de bedoeling is.
3. Een lid kan de reservering van een ander lid annuleren door het nummer in de URL te veranderen.
4. Een test voert een functie uit maar controleert de uitkomst niet.
5. De server stuurt geen `Content-Security-Policy`.

**Hint:** bij één van de vijf is het antwoord niet een tool.
