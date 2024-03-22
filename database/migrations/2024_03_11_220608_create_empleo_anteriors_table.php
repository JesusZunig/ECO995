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
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_terminacion')->nullable();
            $table->string('nombre_compania')->nullable();
            $table->string('tel_compania')->nullable();
            $table->string('d_compania')->nullable();
            $table->string('puesto')->nullable();
            $table->string('sueldo_inicial')->nullable();
            $table->string('sueldo_final')->nullable();
            $table->string('separacion')->nullable();
            $table->string('n_jefe')->nullable();
            $table->string('puesto_jefe')->nullable();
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
