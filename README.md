# Jamin Magazijn

Laravel 13 application for the Jamin warehouse and BE-opdracht 02 supplier and delivery screens.

## Start locally

1. Install PHP/Composer dependencies with `composer install`.
2. Configure your local database connection in `.env`. Never commit `.env` or its credentials.
3. Install frontend dependencies and build assets with `npm install` and `npm run build`.
4. Start Laravel with `php artisan serve` and open the local URL it prints.

The existing project database is expected to be provisioned already. The legacy Jamin import migration now skips an already-complete set of BE01/02 tables, and stops without changing a partial schema. The BE03 migrations add the Contact relation and supplier procedures without replacing existing supplier data. Do not run seeders or a SQL setup script against the existing application database. `db/createscript.sql` is for the original BE01/02 setup; `docs/Create_Database_BE03.sql` and `docs/Create_Stored_Procedures_BE03.sql` are for a separate, empty `Jamin_BE03` database only.

## BE-opdracht 04

The authenticated dashboard links to **Overzicht Allergenen**. Each active product with an allergen appears once; its allergen names and descriptions are combined in that row. Select an allergen and use `?` to see the product's suppliers. The return link retains the selection and page. Both tables show at most four records per page. Only active products and relationships are included; Winegums is inactive in the existing data, so its allergen is not counted.

The BE04 migrations add the four specified records and fill only empty address fields for matching existing contacts. Conflicting IDs or existing procedure names stop the migration without replacing them. Existing supplier names, stock levels and delivery dates are not reset to the example data. The six existing `TINYINT(1)` active columns are retained for compatibility; the new-install script uses `BIT(1)`.

For a separate **empty** MySQL database, select it first and run `docs/Create_Database_BE04.sql`, followed by `docs/Create_Stored_Procedures_BE04.sql`. Do not run the database create script against an existing application database. On the existing application database, use the normal Laravel migrations instead.

Run the isolated tests with `php artisan test --compact tests/Feature/AllergenenOverzichtTest.php tests/Feature/Be04DataMigratieTest.php tests/Unit/PagineringTest.php`. `tests/Feature/AllergenenMysqlTest.php` is a read-only integration test for a MySQL database with the BE04 sample data; it is skipped with the default SQLite configuration. The migration `2026_12_11_211600_update_be04_allergen_product_procedures` refreshes the MySQL procedures for distinct product rows.

## BE-opdracht 02 scenarios

1. **US01 Scenario 01:** open Overzicht Leveranciers and use the box icon to view a supplier's delivered products. Counts use distinct products; product rows show current stock and the latest delivery date.
2. **US01 Scenario 02:** Quality Street has no products; the empty-state message is shown and the page returns to the supplier overview after three seconds.
3. **US02 Scenario 01:** submit a Venco/Mintnopjes delivery of 25 units. The expected stock changes from 453 to 478 and the new delivery is recorded.
4. **US02 Scenario 02:** Basset/Winegums is inactive. A delivery is rejected with the required message; stock and delivery records remain unchanged.

## Tests

Run the focused feature tests with `php artisan test tests/Feature/LeveringControllerTest.php`.

`tests/Feature/Be02ScenariosTest.php` checks all four scenarios against MySQL and uses explicit transactions with rollback for write cases. It is skipped by the default SQLite PHPUnit configuration. To run it, configure PHPUnit's database connection for an isolated MySQL test database that contains the BE-opdracht 02 sample rows; do not point it at a database where test writes must persist.

The database structure and relationships are documented in [docs/Database_Specificatie_Tabel.md](docs/Database_Specificatie_Tabel.md). Place the final video (maximum 60 seconds) in `vids/`.
