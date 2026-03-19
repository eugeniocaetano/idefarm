<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoriaMedicamento extends Model
{
    use HasFactory;

    protected $table = 'categorias_medicamentos';

    public const CREATED_AT = 'criado_em';
    public const UPDATED_AT = 'atualizado_em';

    protected $fillable = [
        'nome',
    ];

    public function medicines(): HasMany
    {
        return $this->hasMany(Medicine::class, 'categoria_id');
    }
}
