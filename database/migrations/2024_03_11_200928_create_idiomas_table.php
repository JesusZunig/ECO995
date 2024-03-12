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
            $table->string('estado_idioma_maneja');
            $table->string('estado_idioma') ->nullable();
            $table->string('nivel_idioma_h')->nullable();
            $table->string('nivel_idioma_e')->nullable();
            $table->string('nivel_idioma_l')->nullable();
            $table->string('certificacion')->nullable();
            $table->string('certificacion_tipo')->nullable();
            $table->string('fecha_certificacion')->nullable();
            $table->string('anos_certificacion')->nullable();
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
