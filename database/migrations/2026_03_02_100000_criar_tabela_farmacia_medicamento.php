<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('farmacia_medicamento')) {
            Schema::create('farmacia_medicamento', function (Blueprint $table): void {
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

        if (Schema::hasTable('pharmacy_medicine')) {
            $itens = DB::table('pharmacy_medicine')->get();
            foreach ($itens as $item) {
                $existe = DB::table('farmacia_medicamento')
                    ->where('farmacia_id', (int) $item->pharmacy_id)
                    ->where('medicamento_id', (int) $item->medicine_id)
                    ->exists();

                if ($existe) {
                    continue;
                }

                DB::table('farmacia_medicamento')->insert([
                    'farmacia_id' => (int) $item->pharmacy_id,
                    'medicamento_id' => (int) $item->medicine_id,
                    'estoque' => (int) $item->stock,
                    'preco' => (float) $item->price,
                    'exige_receita' => (bool) $item->requires_prescription,
                    'ativo' => (bool) $item->is_active,
                    'created_at' => $item->created_at ?? now(),
                    'updated_at' => $item->updated_at ?? now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('farmacia_medicamento');
    }
};
