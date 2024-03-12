<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuerzasArmadas extends Model
{
    use HasFactory;
    public $timestamps=false;  
    protected $fillable =[
        'institucion',
        'nivel_de_estudio',
        'antiguedad',
        'armas_servicio',
        'motivo_baja',
    ];
}
