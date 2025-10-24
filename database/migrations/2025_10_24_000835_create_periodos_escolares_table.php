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
        Schema::create('periodos_escolares', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100); // Ej: "Otoño 2024", "Primavera 2025"
            $table->string('clave', 20)->unique(); // Ej: "2024-2", "2025-1"
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->date('fecha_inicio_inscripciones')->nullable();
            $table->date('fecha_fin_inscripciones')->nullable();
            $table->enum('tipo', ['semestral', 'cuatrimestral', 'trimestral'])->default('semestral');
            $table->boolean('activo')->default(false);
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('clave');
            $table->index('activo');
            $table->index(['fecha_inicio', 'fecha_fin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periodos_escolares');
    }
};
