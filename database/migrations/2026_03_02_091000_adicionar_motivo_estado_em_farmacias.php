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
        Schema::table('pharmacies', function (Blueprint $table): void {
            if (! Schema::hasColumn('pharmacies', 'motivo_estado')) {
                $table->string('motivo_estado', 255)->nullable()->after('estado');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table): void {
            if (Schema::hasColumn('pharmacies', 'motivo_estado')) {
                $table->dropColumn('motivo_estado');
            }
        });
    }
};
