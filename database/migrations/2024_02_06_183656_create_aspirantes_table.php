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
        Schema::create('aspirantes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno');
            $table->date('fecha_de_nacimiento');
            $table->string('estado_de_nacimiento');
            $table->string('municipio_de_nacimiento');
            $table->string('localidad_de_nacimiento');
            $table->string('nacionalidad');
            $table->string('sexo');
            $table->float('peso');
            $table->float('estatura');
            $table->string('tipo_de_sangre');
            $table->string('vive');
            $table->string('estado_civil');
            $table->string('indigena');
            $table->string('estatus')->nullable();
            $table->string('foto')->nullable();
            $table->string('CapAlmPer')->nullable()->comment('Carpeta de almacenamiento Personal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirantes');
    }
};
