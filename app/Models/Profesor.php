<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profesor extends Model
{
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'profesores';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'numero_empleado',
        'departamento',
        'especialidad',
        'grado_academico',
        'calificacion_promedio',
        'años_experiencia',
        'biografia',
        'estatus',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'calificacion_promedio' => 'decimal:2',
        'años_experiencia' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the user that owns the professor.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the inscriptions taught by the professor.
     */
    public function inscripciones(): HasMany
    {
        return $this->hasMany(Inscripcion::class, 'profesor_id');
    }

    /**
     * Get the grades registered by the professor.
     */
    public function calificacionesRegistradas(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'evaluado_por');
    }

    /**
     * Get the attendances registered by the professor.
     */
    public function asistenciasRegistradas(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'registrado_por');
    }

    /**
     * Scope a query to only include active professors.
     */
    public function scopeActive($query)
    {
        return $query->where('estatus', 'activo');
    }

    /**
     * Scope a query to filter by department.
     */
    public function scopeDepartamento($query, string $departamento)
    {
        return $query->where('departamento', $departamento);
    }
}
