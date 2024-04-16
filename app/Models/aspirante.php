<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class aspirante extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $fillable = [
        'nombre',
        'apellido_materno',
        'apellido_paterno',
        'fecha_de_nacimiento',
        'estado_de_nacimiento',
        'municipio_de_nacimiento',
        'localidad_de_nacimiento',
        'nacionalidad',
        'sexo',
        'peso',
        'estatura',
        'tipo_de_sangre',
        'vive_estado',
        'estado_civil',
        'estatus',
        'foto',
        'CapAlmPer',
    ];
}
