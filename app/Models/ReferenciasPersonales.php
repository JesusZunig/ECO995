<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferenciasPersonales extends Model
{
    use HasFactory;
    public $timestamps=false;  
    protected $fillable =[
        'parentesco',
        'nombre_p',
        'domicilio_p',
        'telefono_p',
        'ocupacion_p',
        'conocerlo',

    ];
}
