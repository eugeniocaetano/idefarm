<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_logs', function (Blueprint $table): void {
            $table->id();
            $table->string('term', 120);
            $table->decimal('origin_lat', 10, 7)->nullable();
            $table->decimal('origin_lng', 10, 7)->nullable();
            $table->integer('results_count')->default(0);
            $table->boolean('has_results')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['term', 'has_results']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_logs');
    }
};
