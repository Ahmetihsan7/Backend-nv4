<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('Contact')) {
            Schema::create('Contact', function (Blueprint $table): void {
                $table->unsignedInteger('Id')->autoIncrement()->primary();
                $table->string('ContactPersoon', 100)->nullable();
                $table->string('Straatnaam', 100)->nullable();
                $table->string('Huisnummer', 20)->nullable();
                $table->string('Postcode', 10)->nullable();
                $table->string('Stad', 100)->nullable();
                $table->boolean('IsActief')->default(true);
                $table->string('Opmerking', 250)->nullable();
                $table->dateTime('DatumAangemaakt', 6)->useCurrent();
                $table->dateTime('DatumGewijzigd', 6)->useCurrent()->useCurrentOnUpdate();
                $table->engine = 'InnoDB';
            });

            if (DB::connection()->getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE Contact MODIFY IsActief BIT(1) NOT NULL DEFAULT b'1'");
            }
        }

        if (DB::connection()->getDriverName() === 'mysql' && ! $this->contactUsesInnoDb()) {
            DB::statement('ALTER TABLE Contact ENGINE=InnoDB');
        }

        if (! Schema::hasTable('Leverancier')) {
            throw new RuntimeException('De bestaande tabel Leverancier ontbreekt; de BE03-koppeling kan niet veilig worden aangemaakt.');
        }

        if (! Schema::hasColumn('Leverancier', 'ContactId')) {
            Schema::table('Leverancier', function (Blueprint $table): void {
                $table->unsignedInteger('ContactId')->nullable();
            });
        }

        if (! $this->hasContactForeignKey()) {
            Schema::table('Leverancier', function (Blueprint $table): void {
                $table->foreign('ContactId', 'FK_Leverancier_ContactId')
                    ->references('Id')
                    ->on('Contact')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            });
        }

        DB::table('Leverancier')
            ->whereNull('ContactId')
            ->orderBy('Id')
            ->chunkById(100, function ($leveranciers): void {
                foreach ($leveranciers as $leverancier) {
                    $contact = DB::table('Contact')
                        ->where('ContactPersoon', $leverancier->ContactPersoon)
                        ->whereNotIn('Id', DB::table('Leverancier')->whereNotNull('ContactId')->select('ContactId'))
                        ->orderBy('Id')
                        ->first();

                    if ($contact === null) {
                        $contactId = DB::table('Contact')->insertGetId([
                            'ContactPersoon' => $leverancier->ContactPersoon,
                            'IsActief' => true,
                            'DatumAangemaakt' => now(),
                            'DatumGewijzigd' => now(),
                        ]);
                    } else {
                        $contactId = $contact->Id;
                    }

                    DB::table('Leverancier')
                        ->where('Id', $leverancier->Id)
                        ->whereNull('ContactId')
                        ->update(['ContactId' => $contactId]);
                }
            }, 'Id', 'Id');
    }

    public function down(): void
    {
        throw new RuntimeException('Deze migratie wordt niet teruggedraaid, zodat leverancier- en contactgegevens behouden blijven.');
    }

    private function hasContactForeignKey(): bool
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return false;
        }

        return DB::selectOne(
            'SELECT 1
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
                AND LOWER(TABLE_NAME) = LOWER(?)
                AND COLUMN_NAME = ?
                AND REFERENCED_TABLE_NAME IS NOT NULL
            LIMIT 1',
            ['Leverancier', 'ContactId'],
        ) !== null;
    }

    private function contactUsesInnoDb(): bool
    {
        return DB::selectOne(
            'SELECT 1
            FROM information_schema.tables
            WHERE TABLE_SCHEMA = DATABASE()
                AND LOWER(TABLE_NAME) = LOWER(?)
                AND ENGINE = ?',
            ['Contact', 'InnoDB'],
        ) !== null;
    }
};
