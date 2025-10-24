<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materia extends Model
{
    use SoftDeletes;

    protected $table = 'materias';

    protected $fillable = [
        'clave',
        'nombre',
        'descripcion',
        'creditos',
        'horas_teoricas',
        'horas_practicas',
        'area',
        'semestre_recomendado',
        'prerequisitos',
        'obligatoria',
        'activa',
    ];

    protected $casts = [
        'creditos' => 'integer',
        'horas_teoricas' => 'integer',
        'horas_practicas' => 'integer',
        'semestre_recomendado' => 'integer',
        'prerequisitos' => 'array',
        'obligatoria' => 'boolean',
        'activa' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'materia_id');
    }

    public function scopeActive($query)
    {
        return $query->where('activa', true);
    }

    public function scopeArea($query, string $area)
    {
        return $query->where('area', $area);
    }

    public function scopeObligatoria($query)
    {
        return $query->where('obligatoria', true);
    }
}
