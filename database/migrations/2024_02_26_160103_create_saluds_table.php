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
        Schema::create('saluds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('estado_salud');
            $table->string('tipo_de_enfermedad');
            $table->string('cual_enfermedad')->nullable();
            $table->string('dep_practica');
            $table->string('club_deportivo')->nullable();
            $table->string('pasatiempo');
            $table->string('meta_de_vida');
            $table->string('estatus')->nullable();
            $table->string('extra')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saluds');
    }
};
