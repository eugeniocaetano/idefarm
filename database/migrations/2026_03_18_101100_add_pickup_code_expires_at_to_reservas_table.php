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
        Schema::table('reservas', function (Blueprint $table): void {
            if (! Schema::hasColumn('reservas', 'pickup_code_expires_at')) {
                $table->timestamp('pickup_code_expires_at')->nullable()->after('codigo_levantamento');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table): void {
            if (Schema::hasColumn('reservas', 'pickup_code_expires_at')) {
                $table->dropColumn('pickup_code_expires_at');
            }
        });
    }
};

