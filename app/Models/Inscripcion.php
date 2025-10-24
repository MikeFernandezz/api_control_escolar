<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inscripcion extends Model
{
    use SoftDeletes;

    protected $table = 'inscripciones';

    protected $fillable = [
        'estudiante_id',
        'materia_id',
        'profesor_id',
        'periodo_escolar_id',
        'estatus',
        'grupo',
        'horario',
        'aula',
        'fecha_inscripcion',
        'fecha_baja',
        'motivo_baja',
    ];

    protected $casts = [
        'fecha_inscripcion' => 'date',
        'fecha_baja' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function estudiante(): BelongsTo
    {
        return $this->belongsTo(Estudiante::class, 'estudiante_id');
    }

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function profesor(): BelongsTo
    {
        return $this->belongsTo(Profesor::class, 'profesor_id');
    }

    public function periodoEscolar(): BelongsTo
    {
        return $this->belongsTo(PeriodoEscolar::class, 'periodo_escolar_id');
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'inscripcion_id');
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'inscripcion_id');
    }

    public function scopeCursando($query)
    {
        return $query->where('estatus', 'cursando');
    }

    public function scopeAprobado($query)
    {
        return $query->where('estatus', 'aprobado');
    }
}
