<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharmacies', function (Blueprint $table): void {
            if (! Schema::hasColumn('pharmacies', 'subscription_status')) {
                $table->string('subscription_status', 30)->default('pending')->after('estado');
            }
            if (! Schema::hasColumn('pharmacies', 'subscription_started_at')) {
                $table->timestamp('subscription_started_at')->nullable()->after('subscription_status');
            }
            if (! Schema::hasColumn('pharmacies', 'subscription_ends_at')) {
                $table->timestamp('subscription_ends_at')->nullable()->after('subscription_started_at');
            }
            if (! Schema::hasColumn('pharmacies', 'subscription_last_payment_at')) {
                $table->timestamp('subscription_last_payment_at')->nullable()->after('subscription_ends_at');
            }
            if (! Schema::hasColumn('pharmacies', 'onboarding_payment_token')) {
                $table->string('onboarding_payment_token', 100)->nullable()->after('subscription_last_payment_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pharmacies', function (Blueprint $table): void {
            $columns = [
                'subscription_status',
                'subscription_started_at',
                'subscription_ends_at',
                'subscription_last_payment_at',
                'onboarding_payment_token',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('pharmacies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

