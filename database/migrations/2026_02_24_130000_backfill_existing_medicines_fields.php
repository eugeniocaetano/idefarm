<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('medicines')) {
            return;
        }

        $defaultCategoryId = null;

        if (Schema::hasTable('categorias_medicamentos')) {
            $defaultCategoryId = DB::table('categorias_medicamentos')->where('nome', 'Sem categoria')->value('id');

            if (! $defaultCategoryId) {
                $defaultCategoryId = DB::table('categorias_medicamentos')->insertGetId([
                    'nome' => 'Sem categoria',
                    'criado_em' => now(),
                    'atualizado_em' => now(),
                ]);
            }
        }

        if (Schema::hasColumn('medicines', 'nome') && Schema::hasColumn('medicines', 'name')) {
            DB::table('medicines')
                ->whereNull('nome')
                ->update(['nome' => DB::raw('name')]);
        }

        if (Schema::hasColumn('medicines', 'nome_generico') && Schema::hasColumn('medicines', 'active_ingredient')) {
            DB::table('medicines')
                ->whereNull('nome_generico')
                ->update(['nome_generico' => DB::raw('active_ingredient')]);
        }

        if (Schema::hasColumn('medicines', 'forma_farmaceutica') && Schema::hasColumn('medicines', 'presentation')) {
            DB::table('medicines')
                ->whereNull('forma_farmaceutica')
                ->update(['forma_farmaceutica' => DB::raw('presentation')]);
        }

        if (Schema::hasColumn('medicines', 'tipo_embalagem')) {
            DB::table('medicines')
                ->whereNull('tipo_embalagem')
                ->update(['tipo_embalagem' => 'Nao informado']);
        }

        if (Schema::hasColumn('medicines', 'quantidade_por_embalagem')) {
            DB::table('medicines')
                ->whereNull('quantidade_por_embalagem')
                ->update(['quantidade_por_embalagem' => 'Nao informado']);
        }

        if (Schema::hasColumn('medicines', 'fabricante')) {
            DB::table('medicines')
                ->whereNull('fabricante')
                ->update(['fabricante' => 'Nao informado']);
        }

        if (Schema::hasColumn('medicines', 'pais_de_origem')) {
            DB::table('medicines')
                ->whereNull('pais_de_origem')
                ->update(['pais_de_origem' => 'Nao informado']);
        }

        if ($defaultCategoryId && Schema::hasColumn('medicines', 'categoria_id')) {
            DB::table('medicines')
                ->whereNull('categoria_id')
                ->update(['categoria_id' => $defaultCategoryId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Backfill only; no rollback needed.
    }
};
