# Database Specificatie Tabel - Magazijn Jamin

**Opdracht:** BE-opdracht 01, 02, 03 en 04
**Auteur:** KadhimH  
**Klas:** IO-SD-2509*  
**Actieve database gecontroleerd:** `laravel`
**Nieuwe installatie:** database `Jamin`, via `db/createscript.sql` (alleen een lege database)

---

## 1. Stamtabellen

### 1.1 Tabel: `Product`
Beschrijving: Bevat de basisgegevens van alle snoepgoedproducten.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | TINYINT UNSIGNED | - | Nee | PK (Auto Increment) | - | Unieke identifier van het product |
| `Naam` | VARCHAR | 100 | Nee | - | - | Naam van het snoepgoedproduct |
| `Barcode` | VARCHAR | 13 | Nee | - | - | Streepjescode (EAN) |
| `IsActief` | TINYINT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

---

### 1.2 Tabel: `Leverancier`
Beschrijving: Bevat de contact- en identificatiegegevens van leveranciers.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | TINYINT UNSIGNED | - | Nee | PK (Auto Increment) | - | Unieke identifier van de leverancier |
| `Naam` | VARCHAR | 100 | Nee | - | - | Naam van het leveranciersbedrijf |
| `ContactPersoon` | VARCHAR | 100 | Nee | - | - | Naam van de vaste contactpersoon |
| `LeverancierNummer` | VARCHAR | 20 | Nee | - | - | Uniek nummer van de leverancier (bijv. L1029384719) |
| `Mobiel` | VARCHAR | 15 | Nee | - | - | Mobiel telefoonnummer contactpersoon |
| `IsActief` | TINYINT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

---

### 1.3 Tabel: `Allergeen`
Beschrijving: Bevat de lijst met bekende allergenen die in snoepgoed kunnen voorkomen.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | TINYINT UNSIGNED | - | Nee | PK (Auto Increment) | - | Unieke identifier van het allergeen |
| `Naam` | VARCHAR | 100 | Nee | - | - | Naam van het allergeen (bijv. Gluten, Soja) |
| `Omschrijving` | VARCHAR | 250 | Nee | - | - | Beschrijving van het allergeen |
| `IsActief` | TINYINT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

---

## 2. Koppeltabellen en Afhankelijke Tabellen

### 2.1 Tabel: `Magazijn`
Beschrijving: Bevat de actuele voorraad en verpakkingseenheid van producten in het magazijn.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | TINYINT UNSIGNED | - | Nee | PK (Auto Increment) | - | Unieke identifier voorraadregel |
| `ProductId` | TINYINT UNSIGNED | - | Nee | FK naar `Product(Id)` | - | Referentie naar het gekoppelde product |
| `VerpakkingsEenheid` | DECIMAL | 8,3 | Nee | - | - | Gewicht per verpakkingseenheid in kg |
| `AantalAanwezig` | INT UNSIGNED | 10 | Ja | - | NULL | Aantal verpakkingen op voorraad (NULL = geen voorraad) |
| `IsActief` | TINYINT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

**Foreign Keys:**
- `FK_Magazijn_ProductId`: `ProductId` verwijst naar `Product(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.

---

### 2.2 Tabel: `ProductPerAllergeen`
Beschrijving: Koppeltabel tussen producten en allergenen (veel-op-veel relatie).

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | TINYINT UNSIGNED | - | Nee | PK (Auto Increment) | - | Unieke identifier koppelregel |
| `ProductId` | TINYINT UNSIGNED | - | Nee | FK naar `Product(Id)` | - | Referentie naar product |
| `AllergeenId` | TINYINT UNSIGNED | - | Nee | FK naar `Allergeen(Id)` | - | Referentie naar allergeen |
| `IsActief` | TINYINT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

**Foreign Keys:**
- `FK_ProductPerAllergeen_ProductId`: `ProductId` verwijst naar `Product(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.
- `FK_ProductPerAllergeen_AllergeenId`: `AllergeenId` verwijst naar `Allergeen(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.

---

### 2.3 Tabel: `ProductPerLeverancier`
Beschrijving: Registreert leveringen van producten door leveranciers inclusief verwachte vervolglevering.

| Veldnaam | Datatype | Lengte / Precisie | Nullable | Sleutel | Standaardwaarde | Beschrijving |
|---|---|---|---|---|---|---|
| `Id` | TINYINT UNSIGNED | - | Nee | PK (Auto Increment) | - | Unieke identifier leveringsregel |
| `LeverancierId` | TINYINT UNSIGNED | - | Nee | FK naar `Leverancier(Id)` | - | Referentie naar de leverancier |
| `ProductId` | TINYINT UNSIGNED | - | Nee | FK naar `Product(Id)` | - | Referentie naar het geleverde product |
| `DatumLevering` | DATE | - | Nee | - | - | Datum van levering |
| `Aantal` | INT UNSIGNED | 10 | Nee | - | - | Aantal geleverde eenheden |
| `DatumEerstVolgendeLevering` | DATE | - | Ja | - | NULL | Verwachte datum van eerstvolgende levering |
| `IsActief` | TINYINT | 1 | Nee | - | 1 | Geeft aan of record actief is |
| `Opmerking` | VARCHAR | 250 | Ja | - | NULL | Optionele opmerkingen |
| `DatumAangemaakt` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van creatie record |
| `DatumGewijzigd` | DATETIME | 6 | Nee | - | CURRENT_TIMESTAMP(6) | Tijdstip van laatste wijziging |

**Foreign Keys:**
- `FK_ProductPerLeverancier_LeverancierId`: `LeverancierId` verwijst naar `Leverancier(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.
- `FK_ProductPerLeverancier_ProductId`: `ProductId` verwijst naar `Product(Id)` met `ON DELETE CASCADE ON UPDATE CASCADE`.

---

## BE-opdracht 02: aanvullende controle

Alle zes tabellen bevatten de systeemvelden `IsActief` (`TINYINT(1)`), `Opmerking` (`VARCHAR(250)`, nullable), `DatumAangemaakt` (`DATETIME(6)`) en `DatumGewijzigd` (`DATETIME(6)`). De datums zijn verplicht en hebben `CURRENT_TIMESTAMP(6)` als standaard; `DatumGewijzigd` wordt bij updates automatisch bijgewerkt.

De gecontroleerde actieve database bevatte:

| Tabel | Rijen |
|---|---:|
| `Product` | 13 |
| `Magazijn` | 13 |
| `Allergeen` | 5 |
| `ProductPerAllergeen` | 12 |
| `Leverancier` | 6 |
| `ProductPerLeverancier` | 17 |

De testgegevens bevatten onder meer Venco/Mintnopjes (voorraad 453), Basset/Winegums (inactief product) en Quality Street (geen geleverde producten). De database heeft primary keys op alle tabellen en foreign keys van `Magazijn.ProductId` naar `Product.Id`, `ProductPerAllergeen` naar zowel `Product` als `Allergeen`, en `ProductPerLeverancier` naar zowel `Leverancier` als `Product`.

De drie gebruikte MySQL stored procedures zijn `sp_GetLeveranciersOverzicht`, `sp_GetGeleverdeProducten` en `sp_RegistreerLevering`. De eerste twee tellen unieke producten en tonen de meest recente leveringsdatum; de laatste controleert onder andere of een product actief is voordat voorraad en leveringsrecord worden bijgewerkt. Het complete verse-installatiescript staat in `db/createscript.sql`. Voer dit script niet uit op de bestaande `laravel`-database.

## BE-opdracht 03: leveranciers wijzigen

De bestaande BE02-tabellen blijven behouden. De additieve migratie voegt alleen de tabel `Contact` en de nullable kolom `Leverancier.ContactId` met een foreign key toe. Bestaande `ContactPersoon`- en `Mobiel`-kolommen blijven beschikbaar voor de BE02-pagina's. De Contact-relatie kan zonder adresinformatie starten; straatnaam, huisnummer, postcode en stad zijn nullable omdat de originele BE02-testdata geen adressen bevat.

### Tabel `Contact`

| Veldnaam | Datatype | Nullable | Sleutel | Beschrijving |
|---|---|---|---|---|
| `Id` | INT UNSIGNED | Nee | PK (Auto Increment) | Unieke identifier |
| `ContactPersoon` | VARCHAR(100) | Ja | - | Contactpersoon van de leverancier |
| `Straatnaam` | VARCHAR(100) | Ja | - | Straatnaam; originele testdata bevat geen waarde |
| `Huisnummer` | VARCHAR(20) | Ja | - | Huisnummer, inclusief eventuele toevoeging |
| `Postcode` | VARCHAR(10) | Ja | - | Postcode |
| `Stad` | VARCHAR(100) | Ja | - | Stad |
| `IsActief` | BIT(1) | Nee | - | Actief-indicator, standaard 1 |
| `Opmerking` | VARCHAR(250) | Ja | - | Optionele opmerking |
| `DatumAangemaakt` | DATETIME(6) | Nee | - | Creatietijdstip |
| `DatumGewijzigd` | DATETIME(6) | Nee | - | Wijzigingstijdstip |

### Toevoeging aan tabel `Leverancier`

| Veldnaam | Datatype | Nullable | Sleutel | Beschrijving |
|---|---|---|---|---|
| `ContactId` | INT UNSIGNED | Ja | FK naar `Contact(Id)` | Contactrecord dat bij de leverancier hoort |

`ContactId` heeft een foreign-key-index; een extra unieke index is niet toegevoegd, zodat één contactrecord meerdere leveranciers kan bedienen. De Eloquent-relatie weerspiegelt dit met `Contact::leveranciers()`. Bestaande leveranciers worden in de migratie gekoppeld aan bestaande of nieuw aangemaakte Contact-records op basis van hun `ContactPersoon`; een bestaand leverancierrecord wordt niet vervangen.

De applicatie gebruikt `sp_Be03_GetLeveranciersPaginering`, `sp_Be03_GetLeverancierDetails` en `sp_Be03_UpdateLeverancier` op MySQL via de Laravel-geconfigureerde PDO-verbinding. De updateprocedure schrijft Contact en Leverancier binnen één Laravel-transactie. Op andere database-engines gebruikt de service de getypeerde Eloquent/query-builder-fallback zodat de standaard SQLite-tests en lokale ontwikkeling uitvoerbaar blijven.

De bestaande zes BE01/02-tabellen gebruiken `TINYINT(1)` voor `IsActief`; dit bestaande datatype is ongewijzigd gelaten om eerdere functies en testverwachtingen te behouden. Het volledige BE03 create-script voor de aparte database gebruikt `BIT` voor alle zeven tabellen en `InnoDB` voor betrouwbare foreign keys. De additieve Contact-migratie gebruikt `BIT(1)` en InnoDB.

De nieuwe volledige-installatiescripts voor een **aparte lege database** zijn `docs/Create_Database_BE03.sql` en `docs/Create_Stored_Procedures_BE03.sql`. Ze gebruiken `Jamin_BE03`; voer ze niet uit op `laravel` of een database met bestaande tabellen. De bestaande `db/createscript.sql` en BE02-routes blijven onaangepast.

**Beschikbare opdrachtbronnen:** in de repository zijn geen originele BE03-database- of adresspecificatie en geen schoolformats voor Class Diagram, Testplan of Testrapport gevonden. De adresvelden blijven daarom leeg totdat de originele testdata wordt aangeleverd. De overige BE03-documenten zijn concepten op basis van de aangeleverde opdracht en bestaande BE02-data.

## BE-opdracht 04: allergenenoverzicht

De BE04-feature gebruikt de volgende zeven tabellen: `Product`, `Magazijn`, `Allergeen`, `ProductPerAllergeen`, `Leverancier`, `ProductPerLeverancier` en `Contact`. De kolommen, datatypes, nullability en standaardwaarden staan per tabel in de voorgaande specificaties. Het volledige create-script met structuur, voorbeelddata en foreign keys is [Create_Database_BE04.sql](Create_Database_BE04.sql).

Alle zeven tabellen in het BE04 create-script hebben de systeemvelden `IsActief` (`BIT(1)`, niet nullable, standaard `1`), `Opmerking` (`VARCHAR(250)`, nullable), `DatumAangemaakt` (`DATETIME(6)`, niet nullable, standaard `CURRENT_TIMESTAMP(6)`) en `DatumGewijzigd` (`DATETIME(6)`, niet nullable, automatisch bijgewerkt).

| Tabel | Primary key | Foreign keys |
|---|---|---|
| `Product` | `Id` | - |
| `Magazijn` | `Id` | `ProductId` → `Product.Id` |
| `Allergeen` | `Id` | - |
| `ProductPerAllergeen` | `Id` | `ProductId` → `Product.Id`; `AllergeenId` → `Allergeen.Id` |
| `Leverancier` | `Id` | `ContactId` → `Contact.Id` (nullable) |
| `ProductPerLeverancier` | `Id` | `LeverancierId` → `Leverancier.Id`; `ProductId` → `Product.Id` |
| `Contact` | `Id` | - |

De bestaande applicatiedatabase behoudt voor de oorspronkelijke tabellen de bestaande `TINYINT(1)`-kolommen en bestaande data. De create-script gebruikt `BIT(1)` voor een nieuwe, lege database. De additieve BE04-migratie voegt Drop ninja’s, Hom Ken Food en hun allergenen-/leveranciersrelaties toe zonder bestaande records te vervangen. Voor scenario 03 heeft Hom Ken Food bewust geen gekoppeld contactadres.

De MySQL stored procedures voor het gefilterde allergenenoverzicht, voorraad, productleveranciers en aantallen staan in [Create_Stored_Procedures_BE04.sql](Create_Stored_Procedures_BE04.sql). Het overzicht groepeert per product: een product met meerdere allergenen verschijnt één keer en de allergeennamen en -omschrijvingen worden samengevoegd. De producttelling gebruikt daarom unieke product-ID's. De applicatie roept deze procedures op MySQL aan via voorbereide PDO-statements; de SQLite-fallback is bedoeld voor lokale featuretests.
