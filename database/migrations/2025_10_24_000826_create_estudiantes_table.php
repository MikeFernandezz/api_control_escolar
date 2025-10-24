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
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('matricula', 20)->unique();
            $table->string('carrera', 100);
            $table->integer('semestre')->default(1);
            $table->decimal('promedio_general', 4, 2)->default(0.00);
            $table->string('tutor_nombre')->nullable();
            $table->string('tutor_telefono', 20)->nullable();
            $table->string('tutor_email')->nullable();
            $table->text('observaciones')->nullable();
            $table->enum('estatus', ['activo', 'inactivo', 'egresado', 'baja'])->default('activo');
            $table->timestamps();
            $table->softDeletes();
            
            // Índices para optimización
            $table->index('user_id');
            $table->index('matricula');
            $table->index('estatus');
            $table->index('carrera');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
