<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            if (! Schema::hasColumn('pharmacies', 'nome')) {
                $table->string('nome')->nullable()->after('user_id');
            }
            if (! Schema::hasColumn('pharmacies', 'numero_licenca')) {
                $table->string('numero_licenca', 150)->nullable()->after('nome');
            }
            if (! Schema::hasColumn('pharmacies', 'email')) {
                $table->string('email')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('pharmacies', 'endereco')) {
                $table->string('endereco')->nullable()->after('email');
            }
            if (! Schema::hasColumn('pharmacies', 'cidade')) {
                $table->string('cidade', 150)->nullable()->after('endereco');
            }
            if (! Schema::hasColumn('pharmacies', 'provincia')) {
                $table->string('provincia', 150)->nullable()->after('cidade');
            }
            if (! Schema::hasColumn('pharmacies', 'horario_funcionamento')) {
                $table->string('horario_funcionamento')->nullable()->after('closing_time');
            }
            if (! Schema::hasColumn('pharmacies', 'estado')) {
                $table->enum('estado', ['pendente', 'aprovada', 'bloqueada'])->default('pendente')->after('horario_funcionamento');
            }
            if (! Schema::hasColumn('pharmacies', 'criado_em')) {
                $table->timestamp('criado_em')->nullable()->after('estado');
            }
            if (! Schema::hasColumn('pharmacies', 'atualizado_em')) {
                $table->timestamp('atualizado_em')->nullable()->after('criado_em');
            }
        });

        DB::table('pharmacies')
            ->whereNull('nome')
            ->update([
                'nome' => DB::raw('trade_name'),
            ]);

        DB::table('pharmacies')
            ->whereNull('numero_licenca')
            ->update([
                'numero_licenca' => DB::raw('cnpj'),
            ]);

        DB::table('pharmacies')
            ->whereNull('endereco')
            ->update([
                'endereco' => DB::raw('address'),
            ]);

        DB::table('pharmacies')
            ->whereNull('horario_funcionamento')
            ->orderBy('id')
            ->get(['id', 'opening_time', 'closing_time'])
            ->each(function ($pharmacy): void {
                $opening = $pharmacy->opening_time ? substr((string) $pharmacy->opening_time, 0, 5) : '08:00';
                $closing = $pharmacy->closing_time ? substr((string) $pharmacy->closing_time, 0, 5) : '20:00';

                DB::table('pharmacies')
                    ->where('id', (int) $pharmacy->id)
                    ->update([
                        'horario_funcionamento' => $opening.' - '.$closing,
                    ]);
            });

        DB::table('pharmacies')
            ->whereNull('criado_em')
            ->update([
                'criado_em' => DB::raw('created_at'),
            ]);

        DB::table('pharmacies')
            ->whereNull('atualizado_em')
            ->update([
                'atualizado_em' => DB::raw('updated_at'),
            ]);

        if (! Schema::hasTable('gestor_farmacia')) {
            Schema::create('gestor_farmacia', function (Blueprint $table) {
                $table->id();
                $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('farmacia_id')->constrained('pharmacies')->cascadeOnDelete();
                $table->string('cargo', 100)->nullable();

                $table->unique(['usuario_id', 'farmacia_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gestor_farmacia');

        Schema::table('pharmacies', function (Blueprint $table) {
            $columns = [
                'nome',
                'numero_licenca',
                'email',
                'endereco',
                'cidade',
                'provincia',
                'horario_funcionamento',
                'estado',
                'criado_em',
                'atualizado_em',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('pharmacies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
