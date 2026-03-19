<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservaItem extends Model
{
    use HasFactory;

    protected $table = 'reserva_itens';

    public $timestamps = false;

    protected $fillable = [
        'reserva_id',
        'medicamento_id',
        'quantidade',
        'preco',
        'estado_pagamento',
        'data_pagamento',
        'stock_baixado_em',
    ];

    protected function casts(): array
    {
        return [
            'preco' => 'float',
            'data_pagamento' => 'date',
            'stock_baixado_em' => 'datetime',
        ];
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class, 'reserva_id');
    }

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicamento_id');
    }
}
