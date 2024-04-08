<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('habilidades', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('funcion_que_domina')->nullable()->comment('Habilidades/funciones que sabe referente a la oficina');
            $table->string('equipo_que_maneja')->nullable()->comment('Equipos de oficina que sabe manejar');
            $table->string('software_que_maneja')->nullable()->comment('Programas/herramientas de computadoras que maneja');
            $table->string('Habilidad_que_maneja')->nullable()->comment('Habilidades que sabe fuera de la oficina');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habilidades');
    }
};
