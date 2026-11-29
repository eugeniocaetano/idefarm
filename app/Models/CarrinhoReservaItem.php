<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarrinhoReservaItem extends Model
{
    use HasFactory;

    protected $table = 'carrinho_reserva_itens';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    protected $fillable = [
        'carrinho_reserva_id',
        'farmacia_id',
        'medicamento_id',
        'quantidade',
        'selecionado',
    ];

    protected function casts(): array
    {
        return [
            'quantidade' => 'integer',
            'selecionado' => 'boolean',
            'criado_em' => 'datetime',
            'atualizado_em' => 'datetime',
        ];
    }

    public function carrinho(): BelongsTo
    {
        return $this->belongsTo(CarrinhoReserva::class, 'carrinho_reserva_id');
    }

    public function farmacia(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'farmacia_id');
    }

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicamento_id');
    }
}
