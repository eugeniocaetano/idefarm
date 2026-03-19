<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacy_payouts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pharmacy_id')->constrained('pharmacies')->cascadeOnDelete();
            $table->foreignId('reserva_id')->nullable()->constrained('reservas')->nullOnDelete();
            $table->decimal('total_bruto', 12, 2);
            $table->decimal('taxa_plataforma', 12, 2);
            $table->decimal('total_liquido', 12, 2);
            $table->string('status', 20)->default('pendente');
            $table->foreignId('autorizado_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('autorizado_em')->nullable();
            $table->timestamp('pago_em')->nullable();
            $table->string('observacao', 255)->nullable();
            $table->timestamps();

            $table->index(['status', 'pharmacy_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacy_payouts');
    }
};
