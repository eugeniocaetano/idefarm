<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('carrinhos_reserva')) {
            Schema::create('carrinhos_reserva', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('paciente_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->timestamp('criado_em')->nullable();
                $table->timestamp('atualizado_em')->nullable();
            });
        }

        if (! Schema::hasTable('carrinho_reserva_itens')) {
            Schema::create('carrinho_reserva_itens', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('carrinho_reserva_id')->constrained('carrinhos_reserva')->cascadeOnDelete();
                $table->foreignId('farmacia_id')->constrained('pharmacies')->cascadeOnDelete();
                $table->foreignId('medicamento_id')->constrained('medicines')->cascadeOnDelete();
                $table->unsignedInteger('quantidade');
                $table->boolean('selecionado')->default(true);
                $table->timestamp('criado_em')->nullable();
                $table->timestamp('atualizado_em')->nullable();

                $table->unique(['carrinho_reserva_id', 'farmacia_id', 'medicamento_id'], 'carrinho_reserva_item_unico');
                $table->index(['carrinho_reserva_id', 'selecionado'], 'carrinho_reserva_itens_selecao_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('carrinho_reserva_itens');
        Schema::dropIfExists('carrinhos_reserva');
    }
};
