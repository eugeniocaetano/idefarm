<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('search_terms')) {
            return;
        }

        Schema::create('search_terms', function (Blueprint $table) {
            $table->id();
            $table->string('term', 160)->unique();
            $table->unsignedBigInteger('search_count')->default(0);
            $table->timestamp('last_searched_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_terms');
    }
};
