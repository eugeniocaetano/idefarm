<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comunicados_sistema', function (Blueprint $table): void {
            if (! Schema::hasColumn('comunicados_sistema', 'segmento_cidades')) {
                $table->json('segmento_cidades')->nullable()->after('visivel_farmacia');
            }
            if (! Schema::hasColumn('comunicados_sistema', 'segmento_provincias')) {
                $table->json('segmento_provincias')->nullable()->after('segmento_cidades');
            }
        });
    }

    public function down(): void
    {
        Schema::table('comunicados_sistema', function (Blueprint $table): void {
            if (Schema::hasColumn('comunicados_sistema', 'segmento_cidades')) {
                $table->dropColumn('segmento_cidades');
            }
            if (Schema::hasColumn('comunicados_sistema', 'segmento_provincias')) {
                $table->dropColumn('segmento_provincias');
            }
        });
    }
};
