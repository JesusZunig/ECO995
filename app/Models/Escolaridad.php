<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Escolaridad extends Model
{
    use HasFactory;
    //public $timestamps=false;  
    protected $fillable =[
        'nivel_de_estudio',
        'proceso',
        'nombre_escuela',
        'direccion_escuela',
        'fecha_inicio_escuela',
        'fecha_terminacion',
        'titulo',
        'documento_recibido',
    ];
}

