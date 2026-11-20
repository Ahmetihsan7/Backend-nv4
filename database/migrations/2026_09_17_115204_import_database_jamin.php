<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'Product',
            'Magazijn',
            'Allergeen',
            'ProductPerAllergeen',
            'Leverancier',
            'ProductPerLeverancier',
        ];

        $existingTables = array_filter($tables, fn (string $table): bool => Schema::hasTable($table));

        if (count($existingTables) === count($tables)) {
            return;
        }

        if ($existingTables !== []) {
            throw new RuntimeException(
                'De Jamin-importmigratie is gestopt: een deel van de Jamin-tabellen bestaat al. Controleer het schema voordat je de import uitvoert.'
            );
        }

        DB::unprepared(file_get_contents(database_path('migrations/Database_jamin.sql')));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        throw new RuntimeException('De Jamin-importmigratie wordt niet teruggedraaid, zodat bestaande tabellen en gegevens behouden blijven.');
    }
};
