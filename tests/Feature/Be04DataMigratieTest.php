<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class Be04DataMigratieTest extends TestCase
{
    public function test_migration_adds_missing_records_once_and_only_fills_empty_addresses(): void
    {
        $this->maakTabellen();
        $migratie = require database_path('migrations/2026_12_09_100144_add_be04_allergenen_data.php');
        $migratie->up();
        $migratie->up();

        $this->assertDatabaseHas('Product', ['Id' => 14, 'Naam' => 'Drop ninja’s']);
        $this->assertDatabaseHas('Leverancier', ['Id' => 7, 'ContactId' => null]);
        $this->assertDatabaseHas('ProductPerAllergeen', ['Id' => 13, 'ProductId' => 14, 'AllergeenId' => 5]);
        $this->assertDatabaseHas('ProductPerLeverancier', ['Id' => 18, 'ProductId' => 14, 'LeverancierId' => 7]);
        $this->assertDatabaseHas('Contact', ['Id' => 5, 'Straatnaam' => 'Bestaande straat', 'Stad' => 'Lunteren']);
        $this->assertSame(1, DB::table('Product')->where('Id', 14)->count());
    }

    public function test_conflicting_existing_id_rolls_back_without_overwriting(): void
    {
        $this->maakTabellen();
        DB::table('Leverancier')->insert([
            'Id' => 7, 'Naam' => 'Bestaand', 'ContactPersoon' => 'Anders',
            'LeverancierNummer' => 'ander', 'Mobiel' => 'ander', 'ContactId' => null,
        ]);
        $migratie = require database_path('migrations/2026_12_09_100144_add_be04_allergenen_data.php');

        try {
            $migratie->up();
            $this->fail('Een bestaand afwijkend ID moet de migratie stoppen.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('wijkt af', $exception->getMessage());
        }

        $this->assertDatabaseHas('Leverancier', ['Id' => 7, 'Naam' => 'Bestaand']);
        $this->assertDatabaseMissing('Product', ['Id' => 14]);
    }

    private function maakTabellen(): void
    {
        Schema::create('Product', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->string('Naam');
            $table->string('Barcode');
            $table->boolean('IsActief');
            $table->dateTime('DatumAangemaakt');
            $table->dateTime('DatumGewijzigd');
        });
        Schema::create('Leverancier', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->string('Naam');
            $table->string('ContactPersoon');
            $table->string('LeverancierNummer');
            $table->string('Mobiel');
            $table->integer('ContactId')->nullable();
            $table->boolean('IsActief')->default(true);
            $table->dateTime('DatumAangemaakt')->nullable();
            $table->dateTime('DatumGewijzigd')->nullable();
        });
        Schema::create('Contact', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->string('Straatnaam')->nullable();
            $table->string('Huisnummer')->nullable();
            $table->string('Postcode')->nullable();
            $table->string('Stad')->nullable();
        });
        Schema::create('ProductPerAllergeen', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->integer('ProductId');
            $table->integer('AllergeenId');
            $table->boolean('IsActief');
            $table->dateTime('DatumAangemaakt');
            $table->dateTime('DatumGewijzigd');
        });
        Schema::create('ProductPerLeverancier', function (Blueprint $table): void {
            $table->integer('Id')->primary();
            $table->integer('LeverancierId');
            $table->integer('ProductId');
            $table->date('DatumLevering');
            $table->integer('Aantal');
            $table->date('DatumEerstVolgendeLevering')->nullable();
            $table->boolean('IsActief');
            $table->dateTime('DatumAangemaakt');
            $table->dateTime('DatumGewijzigd');
        });
        DB::table('Contact')->insert(['Id' => 5, 'Straatnaam' => 'Bestaande straat']);
        DB::table('Leverancier')->insert([
            'Id' => 5, 'Naam' => 'De Bron', 'ContactPersoon' => 'Remco Veenstra',
            'LeverancierNummer' => 'L1023857736', 'Mobiel' => '06-34291234', 'ContactId' => 5,
        ]);
    }
}
