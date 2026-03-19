<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reservas')) {
            return;
        }

        if (! Schema::hasColumn('reservas', 'farmacia_reserva_id')) {
            Schema::table('reservas', function (Blueprint $table): void {
                $table->unsignedBigInteger('farmacia_reserva_id')->nullable()->after('farmacia_id');
            });
        }

        $counters = [];
        $reservas = DB::table('reservas')
            ->select(['id', 'farmacia_id'])
            ->orderBy('farmacia_id')
            ->orderBy('criado_em')
            ->orderBy('id')
            ->get();

        foreach ($reservas as $reserva) {
            $farmaciaId = (int) $reserva->farmacia_id;
            $counters[$farmaciaId] = ($counters[$farmaciaId] ?? 0) + 1;

            DB::table('reservas')
                ->where('id', (int) $reserva->id)
                ->update([
                    'farmacia_reserva_id' => $counters[$farmaciaId],
                ]);
        }

        if (! $this->indexExists('reservas_farmacia_seq_unique')) {
            DB::statement('CREATE UNIQUE INDEX reservas_farmacia_seq_unique ON reservas (farmacia_id, farmacia_reserva_id)');
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('reservas')) {
            return;
        }

        if ($this->indexExists('reservas_farmacia_seq_unique')) {
            $driver = DB::connection()->getDriverName();
            DB::statement(
                $driver === 'sqlite'
                    ? 'DROP INDEX reservas_farmacia_seq_unique'
                    : 'DROP INDEX reservas_farmacia_seq_unique ON reservas'
            );
        }

        if (Schema::hasColumn('reservas', 'farmacia_reserva_id')) {
            Schema::table('reservas', function (Blueprint $table): void {
                $table->dropColumn('farmacia_reserva_id');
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
