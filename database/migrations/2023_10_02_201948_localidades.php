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
        Schema::create('Catalogolocalidades', function (Blueprint $table) {
            $table->id();
            $table->string('municipio');
            $table->string('localidad');
            $table->string('latitud')->nullable();
            $table->string('longitud')->nullable();
            $table->string('clave_localidad')->nullable();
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
