<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmacia_medicamento', function (Blueprint $table): void {
            if (! Schema::hasColumn('farmacia_medicamento', 'mostrar_nome_generico_busca')) {
                $table->boolean('mostrar_nome_generico_busca')->default(true)->after('ativo');
            }
            if (! Schema::hasColumn('farmacia_medicamento', 'mostrar_dosagem_busca')) {
                $table->boolean('mostrar_dosagem_busca')->default(true)->after('mostrar_nome_generico_busca');
            }
            if (! Schema::hasColumn('farmacia_medicamento', 'mostrar_preco_busca')) {
                $table->boolean('mostrar_preco_busca')->default(true)->after('mostrar_dosagem_busca');
            }
            if (! Schema::hasColumn('farmacia_medicamento', 'mostrar_receita_busca')) {
                $table->boolean('mostrar_receita_busca')->default(true)->after('mostrar_preco_busca');
            }
        });
    }

    public function down(): void
    {
        Schema::table('farmacia_medicamento', function (Blueprint $table): void {
            $columns = [
                'mostrar_nome_generico_busca',
                'mostrar_dosagem_busca',
                'mostrar_preco_busca',
                'mostrar_receita_busca',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('farmacia_medicamento', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

