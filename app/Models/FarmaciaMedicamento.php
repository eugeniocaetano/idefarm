<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Casts\Attribute;

class FarmaciaMedicamento extends Pivot
{
    protected $table = 'farmacia_medicamento';

    protected $fillable = [
        'farmacia_id',
        'medicamento_id',
        'estoque',
        'preco',
        'exige_receita',
        'ativo',
        'mostrar_nome_generico_busca',
        'mostrar_dosagem_busca',
        'mostrar_preco_busca',
        'mostrar_receita_busca',
        'mostrar_estoque_item_busca',
    ];

    protected function casts(): array
    {
        return [
            'exige_receita' => 'boolean',
            'ativo' => 'boolean',
            'mostrar_nome_generico_busca' => 'boolean',
            'mostrar_dosagem_busca' => 'boolean',
            'mostrar_preco_busca' => 'boolean',
            'mostrar_receita_busca' => 'boolean',
            'mostrar_estoque_item_busca' => 'boolean',
            'preco' => 'decimal:2',
        ];
    }

    public function farmacia(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'farmacia_id');
    }

    // Alias legado
    public function pharmacy(): BelongsTo
    {
        return $this->farmacia();
    }

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicamento_id');
    }

    // Alias legado
    public function medicine(): BelongsTo
    {
        return $this->medicamento();
    }

    // Compatibilidade temporaria para acessos antigos de atributos do pivot.
    protected function stock(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['estoque'] ?? null,
            set: fn ($value) => ['estoque' => $value]
        );
    }

    protected function price(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['preco'] ?? null,
            set: fn ($value) => ['preco' => $value]
        );
    }

    protected function requiresPrescription(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['exige_receita'] ?? null,
            set: fn ($value) => ['exige_receita' => $value]
        );
    }

    protected function isActive(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['ativo'] ?? null,
            set: fn ($value) => ['ativo' => $value]
        );
    }
}
