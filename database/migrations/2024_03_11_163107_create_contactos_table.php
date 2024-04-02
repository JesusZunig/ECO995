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
        Schema::create('contactos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('celular')->comment('Telefono celular');
            $table->string('t_casa')->nullable()->comment('Telefono de casa');
            $table->string('t_alterno')->nullable()->comment('Telefono alterno');
            $table->string('email')->nullable()->comment('Correo electronico');
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('twitter')->nullable();
            $table->string('relacion', 50)->comment('Si es personal o familiar');
            $table->integer('statusCon')->default(1)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos');
    }
};
