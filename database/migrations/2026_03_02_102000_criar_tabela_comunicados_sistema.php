<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comunicados_sistema', function (Blueprint $table): void {
            $table->id();
            $table->string('titulo', 120);
            $table->text('mensagem');
            $table->boolean('ativo')->default(false);
            $table->timestamp('inicio_em')->nullable();
            $table->timestamp('fim_em')->nullable();
            $table->foreignId('criado_por_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['ativo', 'inicio_em', 'fim_em']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comunicados_sistema');
    }
};
