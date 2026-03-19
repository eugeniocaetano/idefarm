<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyLocationValidation extends Model
{
    use HasFactory;

    protected $table = 'pharmacy_location_validations';

    protected $fillable = [
        'pharmacy_id',
        'is_valid',
        'checked_by',
        'checked_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'is_valid' => 'boolean',
            'checked_at' => 'datetime',
        ];
    }

    public function farmacia(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'pharmacy_id');
    }

    public function verificadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
