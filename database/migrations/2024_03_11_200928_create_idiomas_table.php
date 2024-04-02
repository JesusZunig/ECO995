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
        Schema::create('idiomas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('estado_idioma_maneja')->comment('Si o no maneja otro idioma');
            $table->string('estado_idioma') ->nullable()->comment('Otro idioma que maneja');
            $table->string('nivel_idioma_h')->nullable()->comment('Nivel hablado');
            $table->string('nivel_idioma_e')->nullable()->comment('Nivel escrito');;
            $table->string('nivel_idioma_l')->nullable()->comment('Nivel leido');;
            $table->string('certificacion')->nullable()->comment('Si o no tiene certificacion');;
            $table->string('certificacion_tipo')->nullable()->comment('Cual certificacion recibio');;
            $table->string('fecha_certificacion')->nullable();
            $table->string('anos_certificacion')->nullable()->comment('Años que dura la certificacion');;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('idiomas');
    }
};
