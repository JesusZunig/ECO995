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
        Schema::create('referencias_personales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('parentesco')->nullable()->comment('Relación que tiene con la persona');
            $table->string('nombre_p')->nullable()->comment('Nombre completo de la persona');
            $table->string('domicilio_p')->nullable()->comment('Domicilio de la persona');
            $table->string('telefono_p')->nullable()->comment('Telefono de la persona');
            $table->string('ocupacion_p')->nullable()->comment('Ocupacion de la persona');
            $table->string('conocerlo')->nullable()->comment('Tiempo de conocer a la persona');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('referencias_personales');
    }
};
