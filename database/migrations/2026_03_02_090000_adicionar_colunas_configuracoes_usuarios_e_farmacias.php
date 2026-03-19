<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'notificar_estoque_baixo')) {
                $table->boolean('notificar_estoque_baixo')->default(true)->after('longitude');
            }

            if (! Schema::hasColumn('users', 'painel_compacto')) {
                $table->boolean('painel_compacto')->default(false)->after('notificar_estoque_baixo');
            }
        });

        Schema::table('pharmacies', function (Blueprint $table): void {
            if (! Schema::hasColumn('pharmacies', 'notificar_vencidos')) {
                $table->boolean('notificar_vencidos')->default(true)->after('estado');
            }

            if (! Schema::hasColumn('pharmacies', 'notificar_vencimento_proximo')) {
                $table->boolean('notificar_vencimento_proximo')->default(true)->after('notificar_vencidos');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'painel_compacto')) {
                $table->dropColumn('painel_compacto');
            }

            if (Schema::hasColumn('users', 'notificar_estoque_baixo')) {
                $table->dropColumn('notificar_estoque_baixo');
            }
        });

        Schema::table('pharmacies', function (Blueprint $table): void {
            if (Schema::hasColumn('pharmacies', 'notificar_vencimento_proximo')) {
                $table->dropColumn('notificar_vencimento_proximo');
            }

            if (Schema::hasColumn('pharmacies', 'notificar_vencidos')) {
                $table->dropColumn('notificar_vencidos');
            }
        });
    }
};
