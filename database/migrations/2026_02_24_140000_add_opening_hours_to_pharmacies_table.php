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
        Schema::table('pharmacies', function (Blueprint $table) {
            if (! Schema::hasColumn('pharmacies', 'opening_time')) {
                $table->time('opening_time')->default('08:00:00')->after('longitude');
            }

            if (! Schema::hasColumn('pharmacies', 'closing_time')) {
                $table->time('closing_time')->default('20:00:00')->after('opening_time');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('pharmacies', 'closing_time')) {
                $columnsToDrop[] = 'closing_time';
            }

            if (Schema::hasColumn('pharmacies', 'opening_time')) {
                $columnsToDrop[] = 'opening_time';
            }

            if ($columnsToDrop !== []) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
