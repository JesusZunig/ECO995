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
        Schema::create('documentacions', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('id_usuarios');
            $table->foreign('id_usuarios')->references('id')->on('users')->onDelete('cascade');
            $table->string('folio_ine');
            $table->string('afore');
            $table->string('curp');
            $table->string('rfc_sin_homoclave');
            $table->string('homoclave_rfc');
            $table->string('seguro_social');
            $table->string('cartilla_militar');
            $table->string('no_pasaporte');
            $table->string('tiene_licencia');
            $table->string('tipo_licencia')->nullable();
            $table->string('extranjero_documento');
            $table->string('img_ine');
            $table->string('img_curp');
            $table->string('img_cartilla_militar');
            $table->string('estatus')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documentacions');
    }
};
