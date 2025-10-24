<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodoEscolar extends Model
{
    use SoftDeletes;

    protected $table = 'periodos_escolares';

    protected $fillable = [
        'nombre',
        'clave',
        'fecha_inicio',
        'fecha_fin',
        'fecha_inicio_inscripciones',
        'fecha_fin_inscripciones',
        'tipo',
        'activo',
        'observaciones',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'fecha_inicio_inscripciones' => 'date',
        'fecha_fin_inscripciones' => 'date',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'periodo_escolar_id');
    }

    public function scopeActive($query)
    {
        return $query->where('activo', true);
    }

    public function scopeCurrent($query)
    {
        $now = now();
        return $query->where('fecha_inicio', '<=', $now)
            ->where('fecha_fin', '>=', $now)
            ->where('activo', true);
    }

    public function isInscriptionPeriod(): bool
    {
        $now = now();
        return $now->between($this->fecha_inicio_inscripciones, $this->fecha_fin_inscripciones);
    }
}
