<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comunicados_sistema', function (Blueprint $table): void {
            if (! Schema::hasColumn('comunicados_sistema', 'visivel_paciente')) {
                $table->boolean('visivel_paciente')->default(true)->after('duracao_toast_segundos');
            }
            if (! Schema::hasColumn('comunicados_sistema', 'visivel_farmacia')) {
                $table->boolean('visivel_farmacia')->default(true)->after('visivel_paciente');
            }
        });
    }

    public function down(): void
    {
        Schema::table('comunicados_sistema', function (Blueprint $table): void {
            if (Schema::hasColumn('comunicados_sistema', 'visivel_farmacia')) {
                $table->dropColumn('visivel_farmacia');
            }
            if (Schema::hasColumn('comunicados_sistema', 'visivel_paciente')) {
                $table->dropColumn('visivel_paciente');
            }
        });
    }
};
