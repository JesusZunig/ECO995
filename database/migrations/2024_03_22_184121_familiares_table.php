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
        Schema::create('familiares', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('parentesco');
            $table->string('depende')->nullable()->comment('Si el familiar depende o no del aspirante');
            $table->string('vive')->nullable()->comment('Si el familiar aun vive');
            $table->string('sexo')->nullable();
            $table->string('name');
            $table->string('apellido_ma')->comment('Apellido materno');
            $table->string('apellido_pa')->nullable()->comment('Apellido paterno');
            $table->date('fecha_nac')->nullable()->comment('Fecha de nacimiento');
            $table->string('ocupacion_familiar')->nullable()->comment('Ocupacion del familiar');
            $table->string('antecedentes_penales')->nullable()->comment('Antecedentes penales del familiar');
            $table->string('motivo')->nullable()->comment('Motivo de los antecedentes penales');
            $table->string('anexo')->nullable();
            $table->unsignedBigInteger('id_domicilio');
            $table->foreign('id_domicilio')->references('id')->on('domicilios')->onDelete('cascade');
            $table->unsignedBigInteger('id_contacto');
            $table->foreign('id_contacto')->references('id')->on('contactos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
