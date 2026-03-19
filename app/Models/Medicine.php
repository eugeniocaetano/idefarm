<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'active_ingredient',
        'dosage',
        'presentation',
        'is_controlled',
        'data_validade',
        'nome',
        'nome_generico',
        'unidade_dosagem',
        'concentracao',
        'tipo_embalagem',
        'quantidade_por_embalagem',
        'forma_farmaceutica',
        'fabricante',
        'pais_de_origem',
        'exige_receita',
        'categoria_id',
        'codigo_fnm',
    ];

    protected function casts(): array
    {
        return [
            'is_controlled' => 'boolean',
            'exige_receita' => 'boolean',
            'data_validade' => 'date',
        ];
    }

    protected function nome(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->sanitizeMedicineName($value),
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->sanitizeMedicineName($value),
        );
    }

    private function sanitizeMedicineName(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return $trimmed;
        }

        return preg_replace('/\s*\(\s*lote\s*teste[^)]*\)\s*$/iu', '', $trimmed) ?: $trimmed;
    }

    public function pharmacies(): BelongsToMany
    {
        return $this->belongsToMany(Pharmacy::class, 'farmacia_medicamento', 'medicamento_id', 'farmacia_id')
            ->using(FarmaciaMedicamento::class)
            ->withPivot([
                'id',
                'estoque',
                'preco',
                'exige_receita',
                'ativo',
                'mostrar_nome_generico_busca',
                'mostrar_dosagem_busca',
                'mostrar_preco_busca',
                'mostrar_receita_busca',
                'mostrar_estoque_item_busca',
            ])
            ->withTimestamps();
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(CategoriaMedicamento::class, 'categoria_id');
    }

    public function reservaItens(): HasMany
    {
        return $this->hasMany(ReservaItem::class, 'medicamento_id');
    }
}
