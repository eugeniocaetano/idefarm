<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('farmacia_medicamento', function (Blueprint $table): void {
            if (! Schema::hasColumn('farmacia_medicamento', 'mostrar_estoque_item_busca')) {
                $table->boolean('mostrar_estoque_item_busca')->default(true)->after('mostrar_receita_busca');
            }
        });
    }

    public function down(): void
    {
        Schema::table('farmacia_medicamento', function (Blueprint $table): void {
            if (Schema::hasColumn('farmacia_medicamento', 'mostrar_estoque_item_busca')) {
                $table->dropColumn('mostrar_estoque_item_busca');
            }
        });
    }
};

