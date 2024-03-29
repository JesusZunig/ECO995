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
            $table->string('folio_ine')->comment('CIC');
            $table->string('Idciu_ine')->comment('Identificador ciudadano');
            $table->string('afore')->nullable();
            $table->string('curp');
            $table->string('rfc_sin_homoclave');
            $table->string('homoclave_rfc')->nullable();
            $table->string('seguro_social')->nullable();
            $table->string('cartilla_militar');
            $table->string('no_pasaporte')->nullable();
            $table->string('tiene_licencia');
            $table->string('tipo_licencia')->nullable();
            $table->date('FecVenLic')->nullable()->comment('Fecha de vencimiento de la licencia');
            $table->string('extranjero_documento')->nullable();
            $table->string('img_ine')->comment('nombre del documento INE Frontal');
            $table->string('img_ine_rev')->comment('nombre del documento INE Reverso');
            $table->string('img_curp');
            $table->string('img_cartilla_militar');
            $table->string('estatus')->default(1);
            $table->timestamps();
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
