<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Pharmacy extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nome',
        'numero_licenca',
        'nuit',
        'trade_name',
        'cnpj',
        'phone',
        'email',
        'endereco',
        'address',
        'cidade',
        'provincia',
        'latitude',
        'longitude',
        'opening_time',
        'closing_time',
        'horario_funcionamento',
        'estado',
        'motivo_estado',
        'subscription_status',
        'subscription_started_at',
        'subscription_ends_at',
        'subscription_last_payment_at',
        'onboarding_payment_token',
        'commission_type',
        'commission_value',
        'commission_active',
        'notificar_vencidos',
        'notificar_vencimento_proximo',
        'mostrar_estoque_busca',
        'mostrar_nome_generico_busca_default',
        'mostrar_dosagem_busca_default',
        'mostrar_preco_busca_default',
        'mostrar_receita_busca_default',
        'mostrar_estoque_item_busca_default',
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
        'criado_em',
        'atualizado_em',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'notificar_vencidos' => 'boolean',
            'notificar_vencimento_proximo' => 'boolean',
            'mostrar_estoque_busca' => 'boolean',
            'mostrar_nome_generico_busca_default' => 'boolean',
            'mostrar_dosagem_busca_default' => 'boolean',
            'mostrar_preco_busca_default' => 'boolean',
            'mostrar_receita_busca_default' => 'boolean',
            'mostrar_estoque_item_busca_default' => 'boolean',
            'subscription_started_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
            'subscription_last_payment_at' => 'datetime',
            'commission_value' => 'decimal:2',
            'commission_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function medicines(): BelongsToMany
    {
        return $this->belongsToMany(Medicine::class, 'farmacia_medicamento', 'farmacia_id', 'medicamento_id')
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

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class, 'farmacia_id');
    }

    public function gestores(): HasMany
    {
        return $this->hasMany(GestorFarmacia::class, 'farmacia_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(PharmacyNotification::class, 'farmacia_id');
    }

    public function historicosEstado(): HasMany
    {
        return $this->hasMany(HistoricoEstadoFarmacia::class, 'farmacia_id');
    }

    public function locationValidation(): HasOne
    {
        return $this->hasOne(PharmacyLocationValidation::class, 'pharmacy_id');
    }

    public function subscriptionPayments(): HasMany
    {
        return $this->hasMany(PharmacySubscriptionPayment::class, 'pharmacy_id');
    }

    public function hasActiveSubscription(?Carbon $reference = null): bool
    {
        $reference = $reference ?: now();
        $status = strtolower((string) $this->subscription_status);
        $endsAt = $this->subscription_ends_at;

        return $status === 'active'
            && $endsAt instanceof Carbon
            && $endsAt->greaterThan($reference);
    }
}
