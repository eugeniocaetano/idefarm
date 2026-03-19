<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pharmacy_notifications')) {
            return;
        }

        Schema::table('pharmacy_notifications', function (Blueprint $table) {
            if (! Schema::hasColumn('pharmacy_notifications', 'farmacia_id')) {
                $table->foreignId('farmacia_id')->nullable()->after('pharmacy_id')->constrained('pharmacies')->cascadeOnDelete();
            }
        });

        if (Schema::hasColumn('pharmacy_notifications', 'pharmacy_id') && Schema::hasColumn('pharmacy_notifications', 'farmacia_id')) {
            DB::table('pharmacy_notifications')
                ->whereNull('farmacia_id')
                ->update([
                    'farmacia_id' => DB::raw('pharmacy_id'),
                ]);
        }

        Schema::table('pharmacy_notifications', function (Blueprint $table) {
            if (Schema::hasColumn('pharmacy_notifications', 'farmacia_id')) {
                $table->index(['farmacia_id', 'is_read'], 'pharmacy_notifications_farmacia_id_is_read_idx');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('pharmacy_notifications')) {
            return;
        }

        Schema::table('pharmacy_notifications', function (Blueprint $table) {
            if (Schema::hasColumn('pharmacy_notifications', 'farmacia_id')) {
                $table->dropIndex('pharmacy_notifications_farmacia_id_is_read_idx');
                $table->dropConstrainedForeignId('farmacia_id');
            }
        });
    }
};
