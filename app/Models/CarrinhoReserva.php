<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarrinhoReserva extends Model
{
    use HasFactory;

    protected $table = 'carrinhos_reserva';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    protected $fillable = [
        'paciente_id',
    ];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paciente_id');
    }

    public function itens(): HasMany
    {
        return $this->hasMany(CarrinhoReservaItem::class, 'carrinho_reserva_id');
    }
}
