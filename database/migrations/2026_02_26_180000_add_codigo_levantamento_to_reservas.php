<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reservas')) {
            return;
        }

        if (! Schema::hasColumn('reservas', 'codigo_levantamento')) {
            Schema::table('reservas', function (Blueprint $table): void {
                $table->string('codigo_levantamento', 20)->nullable()->after('estado');
            });
        }

        $reservasSemCodigo = DB::table('reservas')
            ->select('id')
            ->whereNull('codigo_levantamento')
            ->get();

        foreach ($reservasSemCodigo as $reserva) {
            $codigo = null;
            do {
                $candidate = strtoupper(Str::random(8));
                $exists = DB::table('reservas')->where('codigo_levantamento', $candidate)->exists();
                if (! $exists) {
                    $codigo = $candidate;
                }
            } while ($codigo === null);

            DB::table('reservas')
                ->where('id', (int) $reserva->id)
                ->update(['codigo_levantamento' => $codigo]);
        }

        if (! $this->indexExists('reservas_codigo_levantamento_unique')) {
            DB::statement('CREATE UNIQUE INDEX reservas_codigo_levantamento_unique ON reservas (codigo_levantamento)');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('reservas')) {
            return;
        }

        if ($this->indexExists('reservas_codigo_levantamento_unique')) {
            $driver = DB::connection()->getDriverName();
            DB::statement(
                $driver === 'sqlite'
                    ? 'DROP INDEX reservas_codigo_levantamento_unique'
                    : 'DROP INDEX reservas_codigo_levantamento_unique ON reservas'
            );
        }

        if (Schema::hasColumn('reservas', 'codigo_levantamento')) {
            Schema::table('reservas', function (Blueprint $table): void {
                $table->dropColumn('codigo_levantamento');
            });
        }
    }

    private function indexExists(string $indexName): bool
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'sqlite') {
            $rows = DB::select("PRAGMA index_list('reservas')");

            foreach ($rows as $row) {
                if (($row->name ?? null) === $indexName) {
                    return true;
                }
            }

            return false;
        }

        if ($driver === 'mysql') {
            return DB::table('information_schema.statistics')
                ->where('table_schema', DB::getDatabaseName())
                ->where('table_name', 'reservas')
                ->where('index_name', $indexName)
                ->exists();
        }

        if ($driver === 'pgsql') {
            return DB::table('pg_indexes')
                ->where('tablename', 'reservas')
                ->where('indexname', $indexName)
                ->exists();
        }

        return false;
    }
};
