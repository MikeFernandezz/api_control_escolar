<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscripcion_id')->constrained('inscripciones')->onDelete('cascade');
            $table->date('fecha');
            $table->time('hora_entrada')->nullable();
            $table->time('hora_salida')->nullable();
            $table->enum('estatus', ['presente', 'ausente', 'retardo', 'justificado'])->default('presente');
            $table->text('justificacion')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('profesores')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para optimización
            $table->index('inscripcion_id');
            $table->index('fecha');
            $table->index('estatus');
            
            // Restricción única: una asistencia por inscripción por día
            $table->unique(['inscripcion_id', 'fecha', 'deleted_at'], 'asistencia_dia_unica');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
