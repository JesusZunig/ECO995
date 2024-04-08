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
        Schema::create('escolaridads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('nivel_de_estudio');
            $table->string('proceso')->comment('Si concluyo, esta en proceso o no concluyo sus estudios');
            $table->string('nombre_escuela')->nullable();
            $table->string('direccion_escuela')->nullable();
            $table->date('fecha_inicio_escuela')->nullable();
            $table->date('fecha_terminacion')->nullable();
            $table->string('titulo')->nullable();
            $table->string('documento_recibido')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escolaridads');
    }
};
