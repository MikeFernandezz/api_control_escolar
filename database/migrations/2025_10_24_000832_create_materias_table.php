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
        Schema::create('materias', function (Blueprint $table) {
            $table->id();
            $table->string('clave', 20)->unique();
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->integer('creditos')->default(0);
            $table->integer('horas_teoricas')->default(0);
            $table->integer('horas_practicas')->default(0);
            $table->string('area', 100)->nullable(); // Área de conocimiento
            $table->integer('semestre_recomendado')->nullable();
            $table->json('prerequisitos')->nullable(); // IDs de materias prerequisito
            $table->boolean('obligatoria')->default(true);
            $table->boolean('activa')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('clave');
            $table->index('nombre');
            $table->index('area');
            $table->index('activa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materias');
    }
};
