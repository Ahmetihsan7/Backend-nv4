<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        $sql = file_get_contents(base_path('docs/Create_Stored_Procedures_BE04.sql'));
        if ($sql === false) {
            throw new RuntimeException('Het BE04-procedurescript kon niet worden gelezen.');
        }

        $namen = ['sp_Be04_AllergenenAantal', 'sp_Be04_AllergenenProducten'];
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        $procedures = [];

        foreach ($namen as $naam) {
            foreach ($statements as $statement) {
                if (preg_match('/^CREATE PROCEDURE '.preg_quote($naam, '/').'\(/', $statement)) {
                    $procedures[$naam] = $statement;
                    break;
                }
            }

            if (! isset($procedures[$naam])) {
                throw new RuntimeException("Procedure {$naam} ontbreekt in het BE04-procedurescript.");
            }
        }

        foreach ($namen as $naam) {
            DB::unprepared("DROP PROCEDURE IF EXISTS {$naam}");
        }

        foreach ($procedures as $procedure) {
            DB::unprepared($procedure);
        }
    }

    public function down(): void
    {
        throw new RuntimeException('De bijgewerkte BE04-procedures worden niet automatisch teruggedraaid.');
    }
};
