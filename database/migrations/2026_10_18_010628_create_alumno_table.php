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
        Schema::create('alumno', function (Blueprint $table) {
            $table->id();
            $table->string("Nombre_Alumno",50)->comment("Nombre completo del alumno");
            $table->string("Telefono",10)->comment("Número de teléfono del alumno");
            $table->string("Correo",50)->comment("Correo electrónico del alumno")->nullable();
            $table->string("Nivel",20)->comment("Nivel del alumno (Básico, Intermedio y Avanzado)");
            $table->date("Fecha_Inscripcion")->comment("Fecha de inscripción del alumno");           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
