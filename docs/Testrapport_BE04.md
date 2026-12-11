# Testrapport – BE-opdracht 04

## Uitgevoerde tests

| Testbestand | Resultaat |
|---|---|
| `tests/Feature/AllergenenOverzichtTest.php` | Geslaagd |
| `tests/Feature/Be04DataMigratieTest.php` | Geslaagd |
| `tests/Unit/PagineringTest.php` | Geslaagd |
| **Totaal** | **11 tests geslaagd, 58 assertions** |

Uitgevoerd met PHP 8.4.26:

```powershell
php artisan test --compact tests/Feature/AllergenenOverzichtTest.php tests/Feature/Be04DataMigratieTest.php tests/Unit/PagineringTest.php
```

De gerichte tests controleren authenticatie, databasefoutafhandeling, allergenenfiltering en alfabetische sortering, paginering, ontbrekende voorraad, leveranciersgegevens, ontbrekende adressen, ongeldige invoer, HTML-escaping en veilige/idempotente migratie.

## Niet uitgevoerd

- `tests/Feature/AllergenenMysqlTest.php` is niet uitgevoerd; deze read-only integratietest vereist een aparte MySQL-database met de BE04-testgegevens en stored procedures.
- Het create-script is niet op de bestaande applicatiedatabase uitgevoerd, om bestaande gegevens te beschermen.
- De browserdemo en screenshot van de testuitvoer zijn niet opgenomen; deze worden apart gemaakt.
- De lokale featurebranch is fast-forward gemerged naar `dev` en daarna naar `main`. Pushen van `main` naar de geconfigureerde GitHub-remote is door GitHub geweigerd met HTTP 403 (geen schrijfrechten); er zijn geen remote wijzigingen aangebracht.

## Volledige testsuite

De volledige suite is ook uitgevoerd. Resultaat: 32 tests geslaagd, 1 test mislukt, 13 errors en 7 overgeslagen. De errors komen uit bestaande authenticatie-, profiel- en magazijntests die in de SQLite-testomgeving geen `users`-tabel vinden; de registratie-test eindigt daardoor ook niet als ingelogde gebruiker. Deze fout ligt buiten de BE04-tests en is niet aangepast.

## Conclusie

De gerichte SQLite-featuretests en de twee unit-tests zijn geslaagd. De volledige suite heeft bestaande, niet-BE04-gerelateerde databasefouten. De MySQL stored-procedure-integratie en de browserdemonstratie moeten nog afzonderlijk worden gecontroleerd voordat alle inleverproducten compleet zijn.
