<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharmacies', function (Blueprint $table): void {
            $table->string('commission_type', 20)->default('percentage');
            $table->decimal('commission_value', 10, 2)->nullable();
            $table->boolean('commission_active')->default(false);
        });

        Schema::table('pharmacy_payouts', function (Blueprint $table): void {
            $table->string('commission_type_applied', 20)->nullable();
            $table->decimal('commission_value_applied', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pharmacy_payouts', function (Blueprint $table): void {
            $table->dropColumn(['commission_type_applied', 'commission_value_applied']);
        });

        Schema::table('pharmacies', function (Blueprint $table): void {
            $table->dropColumn(['commission_type', 'commission_value', 'commission_active']);
        });
    }
};
