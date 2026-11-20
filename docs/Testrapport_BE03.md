# Testrapport – BE-opdracht 03

**Status:** concept; vul dit rapport opnieuw aan nadat de originele schooltests en een geïsoleerde MySQL-omgeving beschikbaar zijn.

## Uitgevoerde controle

| Onderdeel | Resultaat |
|---|---|
| Databasecontrole | De zes BE02-tabellen en zes originele leveranciers waren aanwezig. `Contact` ontbrak. |
| Additieve migraties | Alleen de twee nieuwe BE03-migraties uitgevoerd op de bestaande verbinding; zes Contact-records gekoppeld. Geen leverancierrecord of andere tabel verwijderd. |
| MySQL-schema | `Contact` gebruikt InnoDB en `Leverancier.ContactId` heeft een foreign key naar Contact. |
| MySQL Stored Procedures | Procedures geïnstalleerd. Overzicht gaf maximaal vier resultaten; detail ophalen en een echte update via PDO zijn gecontroleerd. De updateproef is in een transactie teruggedraaid. |
| Create- en Stored Procedure-script | Beide scripts uitgevoerd op de nieuwe, aparte `Jamin_BE03`-database. Zeven InnoDB-tabellen, zeven BIT-velden en de zes originele leveranciers gecontroleerd; de detailsprocedure retourneerde Astra Sweets. |
| BE03 feature- en unittests | 8 tests geslaagd; 59 assertions. |
| Levering-regressietests | 6 tests geslaagd; 28 assertions. |
| Bestaande BE02-scenariotests | 5 tests overgeslagen door de standaard SQLite-testconfiguratie; ze vereisen een aparte MySQL-testdatabase. |
| Volledige testsuite | Eén bestaande registratie-featuretest faalde (`new_users_can_register`); dezelfde test faalde ook afzonderlijk. Dit staat los van de BE03-bestanden en is niet aangepast. |
| Git-branch | `feature_wijzigen_leverancier`; geen merge of push uitgevoerd. |
| Git-branch | `feature_wijzigen_leverancier` |

## Bevindingen en beperkingen

- De repository bevat de oorspronkelijke zes leverancierswaarden maar geen oorspronkelijke adresgegevens of BE03-schoolformats.
- De runtime `php8.4.0` voldoet niet aan de Composer-platformeis; PHP `8.4.26` is beschikbaar en wordt gebruikt voor controles.
- De ingestelde Laravel-verbinding is `laravel`. De historische importmigratie bleef pending en is bewust niet uitgevoerd. De twee nieuwe migraties zijn gericht uitgevoerd.
- De MySQL Stored Procedure update is gecontroleerd binnen een rollback-transactie; de oorspronkelijke Astra Sweets-gegevens zijn daarna teruggelezen.
- De originele BE03-adresgegevens en schoolformats zijn niet in de repository gevonden. Straatnaam, huisnummer, postcode en stad zijn daarom niet verzonnen.
