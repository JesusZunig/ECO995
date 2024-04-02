<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Idioma extends Model
{
    use HasFactory;
    //public $timestamps=false;  
    protected $fillable =[
        'estado_idioma',
        'nivel_idioma_h',
        'nivel_idioma_e',
        'nivel_idioma_l',
        'certificacion',
        'certificacion_tipo',
        'fecha_certificacion',
        'anos_certificacion',

    ];
}
