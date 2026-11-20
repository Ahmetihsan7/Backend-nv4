# Testplan – BE-opdracht 03

**Status:** concept; origineel schoolformat niet aanwezig in de repository.

## Testomgeving en veiligheid

- De standaard feature- en unittests gebruiken PHPUnit's SQLite in-memory database.
- Tests maken uitsluitend tijdelijke Contact- en Leverancier-tabellen en vullen alleen eigen fixtures.
- Voer de migraties of de fresh-install-SQL niet uit tegen de bestaande `laravel`-database.
- Het technische-foutscenario is alleen te simuleren in `APP_ENV=testing` met `LEVERANCIER_SIMULATE_UPDATE_FAILURE=true`; de simulatie is beperkt tot De Bron.
- MySQL Stored Procedures moeten afzonderlijk op een geïsoleerde `Jamin_BE03`-database worden geïnstalleerd en daar met de PDO-route worden gecontroleerd.

## Functionele testgevallen

| ID | Test | Verwacht resultaat |
|---|---|---|
| BE03-01 | Gast opent het wijzigingsoverzicht | Redirect naar login |
| BE03-02 | Ingelogde gebruiker opent overzicht | Server-side pagina's van maximaal vier leveranciers, stabiele sortering en pen-links |
| BE03-03 | Gebruiker opent leveranciersdetails en wijzigformulier | Bestaande gegevens ingevuld; details en knoppen zichtbaar |
| BE03-04 | Astra Sweets opslaan met mobiel `06-39398825` en straat `Den Dolderlaan` | Contact en leverancier opgeslagen; exacte succesmelding; teruglink naar details na 3 seconden |
| BE03-05 | De Bron wijzigen met de teststoring ingeschakeld | Exacte foutmelding; beide records blijven ongewijzigd; teruglink na 3 seconden |
| BE03-06 | Ongeldige verplichte invoer versturen | Laravel-validatiefout en geen databasewijziging |
| BE03-07 | Een ontbrekende leverancier openen | HTTP 404 |

## Unit testgevallen

| ID | Test | Verwacht resultaat |
|---|---|---|
| BE03-U01 | Alle velden geldig, optioneel adres ontbreekt | Validatie slaagt |
| BE03-U02 | Verplichte naam ontbreekt en mobiel is te lang | Validatie faalt op beide velden |

## Regressie

Voer de bestaande `tests/Feature/LeveringControllerTest.php` uit. De bestaande BE02-scenariotests vereisen de aparte MySQL-testdatabase met de BE02-fixtures; wijs die tests niet naar een database waar testwijzigingen bewaard moeten blijven.
