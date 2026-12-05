<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyPayout extends Model
{
    use HasFactory;

    protected $table = 'pharmacy_payouts';

    protected $fillable = [
        'pharmacy_id',
        'reserva_id',
        'total_bruto',
        'taxa_plataforma',
        'commission_type_applied',
        'commission_value_applied',
        'total_liquido',
        'status',
        'autorizado_por_id',
        'autorizado_em',
        'pago_em',
        'observacao',
        'mpesa_transaction_reference',
        'mpesa_third_party_reference',
        'mpesa_transaction_id',
        'mpesa_conversation_id',
        'telefone_destino',
        'tentativas',
        'erro',
        'resposta_gateway',
        'enviado_em',
    ];

    protected function casts(): array
    {
        return [
            'total_bruto' => 'float',
            'taxa_plataforma' => 'float',
            'total_liquido' => 'float',
            'commission_value_applied' => 'decimal:2',
            'autorizado_em' => 'datetime',
            'pago_em' => 'datetime',
            'enviado_em' => 'datetime',
            'tentativas' => 'integer',
            'resposta_gateway' => 'array',
        ];
    }

    public function farmacia(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'pharmacy_id');
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class, 'reserva_id');
    }

    public function autorizadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'autorizado_por_id');
    }
}
