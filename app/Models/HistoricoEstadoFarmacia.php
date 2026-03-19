<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoricoEstadoFarmacia extends Model
{
    use HasFactory;

    protected $table = 'historico_estados_farmacias';

    protected $fillable = [
        'farmacia_id',
        'administrador_id',
        'estado_anterior',
        'estado_novo',
        'motivo',
    ];

    public function farmacia(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'farmacia_id');
    }

    public function administrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administrador_id');
    }
}
