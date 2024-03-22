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
        Schema::create('domicilios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('Entidad_de_nacimiento');
            $table->string('MuNa');
            $table->string('localidad_de_nacimientos');
            $table->string('colonia')->nullable();
            $table->string('calle');
            $table->string('n_interior')->nullable();
            $table->string('n_exterior');
            $table->string('calle_1');
            $table->string('calle_2')->nullable();
            $table->string('referencias_c')->nullable();
            $table->string('coordenadas_x')->nullable();
            $table->string('coordenadas_y')->nullable();
            $table->string('codigo_postal')->nullable();
            $table->string('estatus')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domicilios');
    }
};
