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
        Schema::create('domicilios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('estado')->comment('estado en el que vive el Aspirante');
            $table->string('municipio')->comment('municipio');
            $table->string('localidad')->comment('localidad');
            $table->string('colonia')->comment('colonia');
            $table->string('calle')->comment('Calle en la que vive el Aspirante');
            $table->string('n_interior')->nullable()->comment('numero Interior');
            $table->string('n_exterior')->comment('numero exterior');
            $table->string('calle_1')->comment('esquina con o entre que calle1');
            $table->string('calle_2')->nullable()->comment('entre la calle2');
            $table->string('referencias_c')->comment('referencias del domicilio');
            $table->string('coordenadas_x')->comment('coordenada X -> 21.123456');
            $table->string('coordenadas_y')->comment('coordenada y -> -104.123456');
            $table->string('codigo_postal')->comment('codigo postal ->63000');
            $table->string('relacion', 50)->comment('Si es personal o familiar');
            $table->string('estatus')->default(1);
            $table->timestamps();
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
