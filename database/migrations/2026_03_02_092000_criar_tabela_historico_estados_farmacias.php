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
        if (Schema::hasTable('historico_estados_farmacias')) {
            return;
        }

        Schema::create('historico_estados_farmacias', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('farmacia_id')->constrained('pharmacies')->cascadeOnDelete();
            $table->foreignId('administrador_id')->constrained('users')->cascadeOnDelete();
            $table->string('estado_anterior', 40)->nullable();
            $table->string('estado_novo', 40);
            $table->string('motivo', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historico_estados_farmacias');
    }
};
