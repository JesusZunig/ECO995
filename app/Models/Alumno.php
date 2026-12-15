<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;


    public $table = "alumno";

    protected $fillable = [
        'Nombre_Alumno',
        'Telefono',
        'Correo',
        'Nivel',
        'Fecha_Inscripcion'
    ];

    public $timestamps = false;

}
