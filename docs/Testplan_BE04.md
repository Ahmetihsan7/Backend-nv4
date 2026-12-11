# Testplan – BE-opdracht 04

## Doel en omgeving

Controleer de drie scenario's van User Story 01: allergenenproducten filteren, leveranciersgegevens openen en de adresloze leverancier correct tonen. De feature is alleen beschikbaar voor ingelogde gebruikers. De gerichte feature- en unittests gebruiken PHPUnit's geïsoleerde SQLite-testdatabase.

Gebruik voor tests een PHP-versie die voldoet aan de Composer-platformeis (PHP 8.4.1 of hoger). Voer `docs/Create_Database_BE04.sql` alleen uit op een lege, aparte MySQL-database; het script is niet bedoeld voor de bestaande applicatiedatabase.

## Functionele testgevallen

| ID | Scenario en handelingen | Verwacht resultaat |
|---|---|---|
| BE04-01 | Als gast `/allergenen` of een leveranciersdetail openen | Redirect naar de loginpagina |
| BE04-02 | Als ingelogde manager het allergenenoverzicht openen zonder filter | Alleen producten met actieve allergenen worden alfabetisch getoond, ieder product eenmaal; bij meerdere allergenen worden de namen en omschrijvingen samengevoegd; maximaal vier producten per pagina |
| BE04-03 | `Lactose` kiezen en **Maak selectie** uitvoeren | Alleen Honingdrop, Kruis Drop en Zoute Ruitjes worden getoond |
| BE04-04 | `Soja` kiezen en **Maak selectie** uitvoeren | Alleen Drop ninja’s, Turtles, Zoute Rijen en Zoute Ruitjes worden getoond; onbekende voorraad wordt als **Onbekend** weergegeven |
| BE04-05 | Bij Kruis Drop op `?` klikken | Leverancierspagina toont De Bron met contactpersoon, mobiel en adres; teruglink behoudt filter en overzichtspagina |
| BE04-06 | Bij Drop ninja’s op `?` klikken | Leverancierspagina toont Hom Ken Food en de melding **Er zijn geen adresgegevens bekend** |
| BE04-07 | Een product zonder leverancier openen | Duidelijke melding dat er geen leveranciers bekend zijn |
| BE04-08 | Ongeldige allergeenwaarde, niet-numerieke invoer, pagina 0 of een onbestaande pagina aanvragen | Ongeldige invoer geeft HTTP 422; onbestaande pagina geeft HTTP 404; geen SQL-uitvoering via de parameter |
| BE04-09 | Database niet beschikbaar | HTTP 503 met een Nederlandstalige foutmelding; fout wordt gelogd |
| BE04-10 | Productnaam met HTML-markup in testdata weergeven | Markup wordt ge-escaped en niet als HTML uitgevoerd |

## Unit testgevallen

| ID | Invoer | Verwacht resultaat |
|---|---|---|
| BE04-U01 | 13 records, 4 per pagina | 4 pagina's |
| BE04-U02 | Pagina 2, 4 records per pagina | Offset 4 |

## Uitvoeren

```powershell
php artisan test --compact tests/Feature/AllergenenOverzichtTest.php tests/Feature/Be04DataMigratieTest.php tests/Unit/PagineringTest.php
```

Voor de MySQL-integratiecontrole is daarnaast een aparte MySQL-testdatabase nodig met de BE04-structuur, stored procedures en voorbeeldgegevens. De MySQL-tests mogen niet tegen een database worden uitgevoerd waarin testwijzigingen behouden moeten blijven.
