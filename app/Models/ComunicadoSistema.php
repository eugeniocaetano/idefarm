<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComunicadoSistema extends Model
{
    use HasFactory;

    protected $table = 'comunicados_sistema';

    protected $fillable = [
        'titulo',
        'mensagem',
        'ativo',
        'inicio_em',
        'fim_em',
        'duracao_toast_segundos',
        'visivel_paciente',
        'visivel_farmacia',
        'segmento_cidades',
        'segmento_provincias',
        'criado_por_id',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
            'inicio_em' => 'datetime',
            'fim_em' => 'datetime',
            'duracao_toast_segundos' => 'integer',
            'visivel_paciente' => 'boolean',
            'visivel_farmacia' => 'boolean',
            'segmento_cidades' => 'array',
            'segmento_provincias' => 'array',
        ];
    }

    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'criado_por_id');
    }
}
