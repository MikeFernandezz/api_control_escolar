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
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('cascade');
            $table->foreignId('materia_id')->constrained('materias')->onDelete('cascade');
            $table->foreignId('profesor_id')->nullable()->constrained('profesores')->onDelete('set null');
            $table->foreignId('periodo_escolar_id')->constrained('periodos_escolares')->onDelete('cascade');
            $table->enum('estatus', ['inscrito', 'cursando', 'aprobado', 'reprobado', 'baja'])->default('inscrito');
            $table->string('grupo', 10)->nullable(); // A, B, C, etc.
            $table->string('horario')->nullable();
            $table->string('aula', 50)->nullable();
            $table->date('fecha_inscripcion')->useCurrent();
            $table->date('fecha_baja')->nullable();
            $table->text('motivo_baja')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para optimización
            $table->index('estudiante_id');
            $table->index('materia_id');
            $table->index('profesor_id');
            $table->index('periodo_escolar_id');
            $table->index('estatus');
            
            // Restricción única: un estudiante no puede inscribirse dos veces a la misma materia en el mismo periodo
            $table->unique(['estudiante_id', 'materia_id', 'periodo_escolar_id'], 'inscripcion_unica');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
