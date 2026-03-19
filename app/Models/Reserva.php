<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'reservas';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    protected $fillable = [
        'paciente_id',
        'farmacia_id',
        'farmacia_reserva_id',
        'estado',
        'codigo_levantamento',
        'pickup_code_expires_at',
    ];

    protected function casts(): array
    {
        return [
            'criado_em' => 'datetime',
            'atualizado_em' => 'datetime',
            'pickup_code_expires_at' => 'datetime',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paciente_id');
    }

    public function farmacia(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'farmacia_id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(ReservaItem::class, 'reserva_id');
    }
}
