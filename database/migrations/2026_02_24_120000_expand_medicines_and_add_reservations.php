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
        if (! Schema::hasTable('categorias_medicamentos')) {
            Schema::create('categorias_medicamentos', function (Blueprint $table) {
                $table->id();
                $table->string('nome');
                $table->timestamp('criado_em')->nullable();
                $table->timestamp('atualizado_em')->nullable();
            });
        }

        Schema::table('medicines', function (Blueprint $table) {
            if (! Schema::hasColumn('medicines', 'data_validade')) {
                $table->date('data_validade')->nullable()->after('is_controlled');
            }
            if (! Schema::hasColumn('medicines', 'nome')) {
                $table->string('nome')->nullable()->after('data_validade');
            }
            if (! Schema::hasColumn('medicines', 'nome_generico')) {
                $table->string('nome_generico')->nullable()->after('nome');
            }
            if (! Schema::hasColumn('medicines', 'unidade_dosagem')) {
                $table->string('unidade_dosagem', 100)->nullable()->after('dosage');
            }
            if (! Schema::hasColumn('medicines', 'concentracao')) {
                $table->string('concentracao', 100)->nullable()->after('unidade_dosagem');
            }
            if (! Schema::hasColumn('medicines', 'tipo_embalagem')) {
                $table->string('tipo_embalagem', 50)->nullable()->after('concentracao');
            }
            if (! Schema::hasColumn('medicines', 'quantidade_por_embalagem')) {
                $table->string('quantidade_por_embalagem', 50)->nullable()->after('tipo_embalagem');
            }
            if (! Schema::hasColumn('medicines', 'forma_farmaceutica')) {
                $table->string('forma_farmaceutica', 100)->nullable()->after('quantidade_por_embalagem');
            }
            if (! Schema::hasColumn('medicines', 'fabricante')) {
                $table->string('fabricante')->nullable()->after('forma_farmaceutica');
            }
            if (! Schema::hasColumn('medicines', 'pais_de_origem')) {
                $table->string('pais_de_origem')->nullable()->after('fabricante');
            }
            if (! Schema::hasColumn('medicines', 'exige_receita')) {
                $table->boolean('exige_receita')->default(false)->after('pais_de_origem');
            }
            if (! Schema::hasColumn('medicines', 'categoria_id')) {
                $table->foreignId('categoria_id')
                    ->nullable()
                    ->after('exige_receita')
                    ->constrained('categorias_medicamentos')
                    ->nullOnDelete();
            }
            if (! Schema::hasColumn('medicines', 'codigo_fnm')) {
                $table->integer('codigo_fnm')->nullable()->after('categoria_id');
            }
        });

        if (Schema::hasColumn('medicines', 'nome')) {
            DB::table('medicines')
                ->whereNull('nome')
                ->update(['nome' => DB::raw('name')]);
        }

        if (! Schema::hasTable('reservas')) {
            Schema::create('reservas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('paciente_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('farmacia_id')->constrained('pharmacies')->cascadeOnDelete();
                $table->enum('estado', ['pendente', 'confirmada', 'levantada', 'cancelada'])->default('pendente');
                $table->timestamp('criado_em')->nullable();
                $table->timestamp('atualizado_em')->nullable();
            });
        }

        if (! Schema::hasTable('reserva_itens')) {
            Schema::create('reserva_itens', function (Blueprint $table) {
                $table->id();
                $table->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
                $table->foreignId('medicamento_id')->constrained('medicines')->cascadeOnDelete();
                $table->integer('quantidade');
                $table->double('preco')->nullable();
                $table->string('estado_pagamento', 30)->nullable();
                $table->date('data_pagamento')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserva_itens');
        Schema::dropIfExists('reservas');

        Schema::table('medicines', function (Blueprint $table) {
            if (Schema::hasColumn('medicines', 'categoria_id')) {
                $table->dropConstrainedForeignId('categoria_id');
            }

            $columns = [
                'data_validade',
                'nome',
                'nome_generico',
                'unidade_dosagem',
                'concentracao',
                'tipo_embalagem',
                'quantidade_por_embalagem',
                'forma_farmaceutica',
                'fabricante',
                'pais_de_origem',
                'exige_receita',
                'codigo_fnm',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('medicines', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::dropIfExists('categorias_medicamentos');
    }
};
