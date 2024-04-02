<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habilidades extends Model
{
    use HasFactory;
    /* public $timestamps = false; */
    protected $fillable = [
        'id_usuarios',
        'funcion_que_domina',
        'equipo_que_maneja',
        'software_que_maneja',
        'Habilidad_que_maneja',
    ];
}
