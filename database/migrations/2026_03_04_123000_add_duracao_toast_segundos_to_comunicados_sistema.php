<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comunicados_sistema', function (Blueprint $table): void {
            if (! Schema::hasColumn('comunicados_sistema', 'duracao_toast_segundos')) {
                $table->unsignedTinyInteger('duracao_toast_segundos')->default(12)->after('fim_em');
            }
        });
    }

    public function down(): void
    {
        Schema::table('comunicados_sistema', function (Blueprint $table): void {
            if (Schema::hasColumn('comunicados_sistema', 'duracao_toast_segundos')) {
                $table->dropColumn('duracao_toast_segundos');
            }
        });
    }
};
