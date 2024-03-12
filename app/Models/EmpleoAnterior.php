<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpleoAnterior extends Model
{
    use HasFactory;
    public $timestamps=false;  
    protected $fillable = [
            'fecha_inicio',
            'fecha_terminacion',
            'nombre_compania',
            'tel_compania',
            'd_compania',
            'puesto',
            'sueldo_inicial',
            'sueldo_final',
            'separacion',
            'n_jefe',
            'puesto_jefe',
    ];
}
