<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    public $table = "pagos";

    protected $fillable = [
        'id_alumno',
        'Folio',
        'fecha_pago',
        'Mes_pagado',
        'Monto',
        'Quien_cobra'
    ];

    public $timestamps = false;
}
