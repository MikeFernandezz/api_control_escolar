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
        Schema::create('profesores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('numero_empleado', 20)->unique();
            $table->string('departamento', 100);
            $table->string('especialidad')->nullable();
            $table->string('grado_academico', 100)->nullable(); // Licenciatura, Maestría, Doctorado
            $table->decimal('calificacion_promedio', 3, 2)->default(0.00); // Evaluación por estudiantes
            $table->integer('años_experiencia')->default(0);
            $table->text('biografia')->nullable();
            $table->enum('estatus', ['activo', 'inactivo', 'sabático'])->default('activo');
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para optimización
            $table->index('user_id');
            $table->index('numero_empleado');
            $table->index('departamento');
            $table->index('estatus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profesores');
    }
};
