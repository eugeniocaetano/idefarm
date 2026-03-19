<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GestorFarmacia extends Model
{
    use HasFactory;

    protected $table = 'gestor_farmacia';

    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'farmacia_id',
        'cargo',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function farmacia(): BelongsTo
    {
        return $this->belongsTo(Pharmacy::class, 'farmacia_id');
    }
}
