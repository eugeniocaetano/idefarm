<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharmacies', function (Blueprint $table): void {
            if (! Schema::hasColumn('pharmacies', 'mostrar_nome_generico_busca_default')) {
                $table->boolean('mostrar_nome_generico_busca_default')->default(true)->after('mostrar_estoque_busca');
            }
            if (! Schema::hasColumn('pharmacies', 'mostrar_dosagem_busca_default')) {
                $table->boolean('mostrar_dosagem_busca_default')->default(true)->after('mostrar_nome_generico_busca_default');
            }
            if (! Schema::hasColumn('pharmacies', 'mostrar_preco_busca_default')) {
                $table->boolean('mostrar_preco_busca_default')->default(true)->after('mostrar_dosagem_busca_default');
            }
            if (! Schema::hasColumn('pharmacies', 'mostrar_receita_busca_default')) {
                $table->boolean('mostrar_receita_busca_default')->default(true)->after('mostrar_preco_busca_default');
            }
            if (! Schema::hasColumn('pharmacies', 'mostrar_estoque_item_busca_default')) {
                $table->boolean('mostrar_estoque_item_busca_default')->default(true)->after('mostrar_receita_busca_default');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table): void {
            foreach ([
                'mostrar_estoque_item_busca_default',
                'mostrar_receita_busca_default',
                'mostrar_preco_busca_default',
                'mostrar_dosagem_busca_default',
                'mostrar_nome_generico_busca_default',
            ] as $column) {
                if (Schema::hasColumn('pharmacies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
