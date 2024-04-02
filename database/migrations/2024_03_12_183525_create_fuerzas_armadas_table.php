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
        Schema::create('fuerzas_armadas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('Institucion', 50)->nullable()->comment('Institucion armada');
            $table->string('Grado', 50)->nullable()->comment('Grado militar maximo');
            $table->integer('Antig')->nullable()->comment('Años de servicio');
            $table->string('Arm_Serv', 100)->nullable()->comment('Armas o servicios en donde pertenecio');
            $table->string('motivBaja', 255)->nullable()->comment('Motivo de baja de la institucion');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuerzas_armadas');
    }
};
