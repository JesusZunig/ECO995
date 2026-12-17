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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_alumno');
            $table->foreign('id_alumno')->references('id')->on('alumno')->onDelete('cascade');
            $table->string("Folio", 10)->comment("Folio que se genera para el recibo de pago");
            $table->date("fecha_pago")->comment("Fecha en la que se realizó el pago del curso");
            $table->string("Concepto_pago", 50)->comment('Si el pago es Mensualidad o inscripción');
            $table->string("Mes_pagado", 10)->comment("Mes que se está pagando");
            $table->string("Anio_pagado", 4)->comment("Año que se está pagando");
            $table->integer("Monto")->comment("Cantidad de dinero que se está pagando por el mes");
            $table->string("Forma_pago", 20)->comment("Forma en la que se pagó el mes del curso (efectivo/transferencia)");
            $table->string("Quien_cobra", 50)->comment("Quien recibe el pago");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
