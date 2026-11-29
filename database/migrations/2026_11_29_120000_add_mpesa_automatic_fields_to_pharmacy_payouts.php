<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharmacy_payouts', function (Blueprint $table): void {
            $table->string('mpesa_transaction_reference', 40)->nullable();
            $table->string('mpesa_third_party_reference', 40)->nullable()->unique();
            $table->string('mpesa_transaction_id', 100)->nullable()->index();
            $table->string('mpesa_conversation_id', 100)->nullable();
            $table->string('telefone_destino', 20)->nullable();
            $table->unsignedInteger('tentativas')->default(0);
            $table->text('erro')->nullable();
            $table->json('resposta_gateway')->nullable();
            $table->timestamp('enviado_em')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pharmacy_payouts', function (Blueprint $table): void {
            $table->dropUnique(['mpesa_third_party_reference']);
            $table->dropIndex(['mpesa_transaction_id']);
            $table->dropColumn([
                'mpesa_transaction_reference',
                'mpesa_third_party_reference',
                'mpesa_transaction_id',
                'mpesa_conversation_id',
                'telefone_destino',
                'tentativas',
                'erro',
                'resposta_gateway',
                'enviado_em',
            ]);
        });
    }
};
