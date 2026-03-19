<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'pharmacy_id',
        'farmacia_id',
        'type',
        'title',
        'message',
        'data',
        'is_read',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'is_read' => 'boolean',
            'read_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $notification): void {
            $pharmacyId = (int) ($notification->farmacia_id ?: $notification->pharmacy_id ?: 0);
            if ($pharmacyId <= 0) {
                return;
            }

            $notification->farmacia_id = $pharmacyId;
            $notification->pharmacy_id = $pharmacyId;
        });
    }

    public function pharmacy(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'farmacia_id');
    }

    public function farmacia(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'farmacia_id');
    }
}
