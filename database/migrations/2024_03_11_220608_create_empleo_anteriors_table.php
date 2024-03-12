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
        Schema::create('empleo_anteriors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->date('fecha_inicio');
            $table->date('fecha_terminacion');
            $table->string('nombre_compania');
            $table->string('tel_compania');
            $table->string('d_compania');
            $table->string('puesto');
            $table->string('sueldo_inicial');
            $table->string('sueldo_final');
            $table->string('separacion');
            $table->string('n_jefe');
            $table->string('puesto_jefe');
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
