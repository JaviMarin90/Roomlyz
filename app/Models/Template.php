<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'plan',
        'blade_file',
        'activo',
        'descripcion',
        'thumbnail',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    public function scopeActiveForPlan($query, string $plan)
    {
        return $query->where('plan', $plan)->where('activo', true);
    }
}
