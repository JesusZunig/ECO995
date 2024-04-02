<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domicilio extends Model
{
    use HasFactory;
    /* public $timestamps = false; */
    protected $fillable = [
        'Entidad_de_nacimiento',
        'MuNa',
        'localidad_de_nacimientos',
        'calle',
        'n_interior',
        'n_exterior',
        'calle_1',
        'calle_2',
        'referencias_c',
        'coordenadas_x',
        'coordenadas_y',
        'codigo_postal',
        'relacion'
    ];

}
