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
        Schema::create('calificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscripcion_id')->constrained('inscripciones')->onDelete('cascade');
            $table->enum('tipo', ['parcial_1', 'parcial_2', 'parcial_3', 'final', 'extraordinario', 'regularizacion'])->default('parcial_1');
            $table->decimal('calificacion', 5, 2);
            $table->integer('porcentaje')->default(100); // Porcentaje de peso en la calificación final
            $table->date('fecha_evaluacion');
            $table->foreignId('evaluado_por')->nullable()->constrained('profesores')->onDelete('set null');
            $table->text('observaciones')->nullable();
            $table->string('folio')->nullable(); // Folio oficial de la calificación
            $table->boolean('definitiva')->default(false);
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para optimización
            $table->index('inscripcion_id');
            $table->index('tipo');
            $table->index('fecha_evaluacion');
            
            // Restricción para evitar duplicados de calificaciones del mismo tipo
            $table->unique(['inscripcion_id', 'tipo', 'deleted_at'], 'calificacion_tipo_unica');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calificaciones');
    }
};
