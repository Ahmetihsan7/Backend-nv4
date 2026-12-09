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

        $procedures = array_filter(array_map('trim', explode(';', $sql)));
        foreach ($procedures as $procedure) {
            if (! preg_match('/^CREATE PROCEDURE (sp_Be04_[A-Za-z]+)\(/', $procedure, $matches)) {
                throw new RuntimeException('Ongeldige procedure in het BE04-procedurescript.');
            }

            if (DB::selectOne(
                'SELECT ROUTINE_NAME FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE() AND ROUTINE_NAME = ?',
                [$matches[1]],
            ) !== null) {
                throw new RuntimeException("Procedure {$matches[1]} bestaat al; deze wordt niet overschreven.");
            }
        }

        foreach ($procedures as $procedure) {
            DB::unprepared($procedure);
        }
    }

    public function down(): void
    {
        throw new RuntimeException('De BE04-procedures worden niet automatisch verwijderd.');
    }
};
