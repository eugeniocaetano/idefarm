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
        Schema::table('pharmacies', function (Blueprint $table): void {
            if (! Schema::hasColumn('pharmacies', 'nuit')) {
                $table->string('nuit', 30)->nullable()->after('numero_licenca');
            }

            if (! Schema::hasColumn('pharmacies', 'documento_nuit_path')) {
                $table->string('documento_nuit_path')->nullable()->after('nuit');
            }
            if (! Schema::hasColumn('pharmacies', 'documento_nuit_nome')) {
                $table->string('documento_nuit_nome')->nullable()->after('documento_nuit_path');
            }
            if (! Schema::hasColumn('pharmacies', 'documento_nuit_mime')) {
                $table->string('documento_nuit_mime', 120)->nullable()->after('documento_nuit_nome');
            }

            if (! Schema::hasColumn('pharmacies', 'documento_alvara_licenca_path')) {
                $table->string('documento_alvara_licenca_path')->nullable()->after('documento_nuit_mime');
            }
            if (! Schema::hasColumn('pharmacies', 'documento_alvara_licenca_nome')) {
                $table->string('documento_alvara_licenca_nome')->nullable()->after('documento_alvara_licenca_path');
            }
            if (! Schema::hasColumn('pharmacies', 'documento_alvara_licenca_mime')) {
                $table->string('documento_alvara_licenca_mime', 120)->nullable()->after('documento_alvara_licenca_nome');
            }

            if (! Schema::hasColumn('pharmacies', 'documento_bi_responsavel_path')) {
                $table->string('documento_bi_responsavel_path')->nullable()->after('documento_alvara_licenca_mime');
            }
            if (! Schema::hasColumn('pharmacies', 'documento_bi_responsavel_nome')) {
                $table->string('documento_bi_responsavel_nome')->nullable()->after('documento_bi_responsavel_path');
            }
            if (! Schema::hasColumn('pharmacies', 'documento_bi_responsavel_mime')) {
                $table->string('documento_bi_responsavel_mime', 120)->nullable()->after('documento_bi_responsavel_nome');
            }

            if (! Schema::hasColumn('pharmacies', 'documento_comprovativo_endereco_path')) {
                $table->string('documento_comprovativo_endereco_path')->nullable()->after('documento_bi_responsavel_mime');
            }
            if (! Schema::hasColumn('pharmacies', 'documento_comprovativo_endereco_nome')) {
                $table->string('documento_comprovativo_endereco_nome')->nullable()->after('documento_comprovativo_endereco_path');
            }
            if (! Schema::hasColumn('pharmacies', 'documento_comprovativo_endereco_mime')) {
                $table->string('documento_comprovativo_endereco_mime', 120)->nullable()->after('documento_comprovativo_endereco_nome');
            }
        });

        Schema::table('pharmacies', function (Blueprint $table): void {
            if (Schema::hasColumn('pharmacies', 'nuit')) {
                $table->index('nuit', 'pharmacies_nuit_index');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        try {
            Schema::table('pharmacies', function (Blueprint $table): void {
                $table->dropIndex('pharmacies_nuit_index');
            });
        } catch (\Throwable $exception) {
            // ignora se o índice não existir
        }

        Schema::table('pharmacies', function (Blueprint $table): void {
            $columns = [
                'nuit',
                'documento_nuit_path',
                'documento_nuit_nome',
                'documento_nuit_mime',
                'documento_alvara_licenca_path',
                'documento_alvara_licenca_nome',
                'documento_alvara_licenca_mime',
                'documento_bi_responsavel_path',
                'documento_bi_responsavel_nome',
                'documento_bi_responsavel_mime',
                'documento_comprovativo_endereco_path',
                'documento_comprovativo_endereco_nome',
                'documento_comprovativo_endereco_mime',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('pharmacies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
