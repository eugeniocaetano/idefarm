<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacySubscriptionPayment extends Model
{
    use HasFactory;

    protected $table = 'pharmacy_subscription_payments';

    protected $fillable = [
        'pharmacy_id',
        'user_id',
        'provider',
        'type',
        'status',
        'paypal_order_id',
        'paypal_capture_id',
        'amount',
        'currency',
        'paid_at',
        'period_start',
        'period_end',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'paid_at' => 'datetime',
            'period_start' => 'datetime',
            'period_end' => 'datetime',
            'payload' => 'array',
        ];
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

