<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacy_location_validations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->cascadeOnDelete();
            $table->boolean('is_valid')->default(true);
            $table->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('checked_at')->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->unique('pharmacy_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacy_location_validations');
    }
};
