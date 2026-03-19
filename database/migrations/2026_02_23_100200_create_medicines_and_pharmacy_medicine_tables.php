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
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('active_ingredient');
            $table->string('dosage')->nullable();
            $table->string('presentation')->nullable();
            $table->boolean('is_controlled')->default(false);
            $table->timestamps();
        });

        Schema::create('farmacia_medicamento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farmacia_id')->constrained('pharmacies')->cascadeOnDelete();
            $table->foreignId('medicamento_id')->constrained('medicines')->cascadeOnDelete();
            $table->unsignedInteger('estoque')->default(0);
            $table->decimal('preco', 10, 2)->default(0);
            $table->boolean('exige_receita')->default(false);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->unique(['farmacia_id', 'medicamento_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmacia_medicamento');
        Schema::dropIfExists('medicines');
    }
};
