<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Calificacion extends Model
{
    use SoftDeletes;

    protected $table = 'calificaciones';

    protected $fillable = [
        'inscripcion_id',
        'tipo',
        'calificacion',
        'porcentaje',
        'fecha_evaluacion',
        'evaluado_por',
        'observaciones',
        'folio',
        'definitiva',
    ];

    protected $casts = [
        'calificacion' => 'decimal:2',
        'porcentaje' => 'integer',
        'fecha_evaluacion' => 'date',
        'definitiva' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function inscripcion(): BelongsTo
    {
        return $this->belongsTo(Inscripcion::class, 'inscripcion_id');
    }

    public function evaluador(): BelongsTo
    {
        return $this->belongsTo(Profesor::class, 'evaluado_por');
    }

    public function scopeDefinitiva($query)
    {
        return $query->where('definitiva', true);
    }

    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function isAprobatoria(): bool
    {
        return $this->calificacion >= 6.0;
    }
}
