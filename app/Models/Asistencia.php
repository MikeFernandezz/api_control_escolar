<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    use SoftDeletes;

    protected $table = 'asistencias';

    protected $fillable = [
        'inscripcion_id',
        'fecha',
        'hora_entrada',
        'hora_salida',
        'estatus',
        'justificacion',
        'registrado_por',
    ];

    protected $casts = [
        'fecha' => 'date',
        'hora_entrada' => 'datetime:H:i',
        'hora_salida' => 'datetime:H:i',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function inscripcion(): BelongsTo
    {
        return $this->belongsTo(Inscripcion::class, 'inscripcion_id');
    }

    public function registrador(): BelongsTo
    {
        return $this->belongsTo(Profesor::class, 'registrado_por');
    }

    public function scopePresente($query)
    {
        return $query->where('estatus', 'presente');
    }

    public function scopeAusente($query)
    {
        return $query->where('estatus', 'ausente');
    }

    public function scopeFecha($query, $fecha)
    {
        return $query->whereDate('fecha', $fecha);
    }
}
