<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            if (! Schema::hasColumn('pharmacies', 'mostrar_estoque_busca')) {
                $table->boolean('mostrar_estoque_busca')->default(true)->after('closing_time');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            if (Schema::hasColumn('pharmacies', 'mostrar_estoque_busca')) {
                $table->dropColumn('mostrar_estoque_busca');
            }
        });
    }
};
