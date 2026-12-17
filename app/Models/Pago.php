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
        'Concepto_pago',
        'Mes_pagado',
        'Anio_pagado',
        'Forma_pago',
        'Monto',
        'Quien_cobra'
    ];

    public $timestamps = false;

    public function Alumno()
    {
        return $this->belongsTo(Alumno::class, 'id_alumno', 'id');
    }
}
