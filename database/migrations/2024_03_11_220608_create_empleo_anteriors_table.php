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
        Schema::create('empleo_anteriors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->date('fecha_inicio')->nullable()->comment('Fecha aproximada de inicio de labores');
            $table->date('fecha_terminacion')->nullable()->comment('Fecha aproximada de renuncia/despido');
            $table->string('nombre_compania')->nullable()->comment('Nombre de la empresa');
            $table->string('tel_compania')->nullable()->comment('Telefono de la empresa');
            $table->string('d_compania')->nullable()->comment('Dirección en donde se encuentra la empresa');
            $table->string('puesto')->nullable()->comment('Puesto que tenia el aspirante al salirse de su antiguo trabajo');
            $table->string('sueldo_inicial')->nullable()->comment('Sueldo al entrar');
            $table->string('sueldo_final')->nullable()->comment('Sueldo al salir');
            $table->string('separacion')->nullable()->comment('Motivo de separación del aspirante del su antiguo trabajo');
            $table->string('n_jefe')->nullable()->comment('Nombre completo del jefe');
            $table->string('puesto_jefe')->nullable()->comment('Puesto que tiene el jefe');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleo_anteriors');
    }
};
