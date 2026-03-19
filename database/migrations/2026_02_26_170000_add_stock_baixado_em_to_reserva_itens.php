<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('reserva_itens')) {
            return;
        }

        if (! Schema::hasColumn('reserva_itens', 'stock_baixado_em')) {
            Schema::table('reserva_itens', function (Blueprint $table): void {
                $table->timestamp('stock_baixado_em')->nullable()->after('data_pagamento');
            });
        }

        DB::table('reserva_itens')
            ->whereNull('stock_baixado_em')
            ->update(['stock_baixado_em' => now()]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('reserva_itens')) {
            return;
        }

        if (Schema::hasColumn('reserva_itens', 'stock_baixado_em')) {
            Schema::table('reserva_itens', function (Blueprint $table): void {
                $table->dropColumn('stock_baixado_em');
            });
        }
    }
};

