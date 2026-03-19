<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'term',
        'origin_lat',
        'origin_lng',
        'results_count',
        'has_results',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'origin_lat' => 'float',
            'origin_lng' => 'float',
            'results_count' => 'integer',
            'has_results' => 'boolean',
            'created_at' => 'datetime',
        ];
    }
}
