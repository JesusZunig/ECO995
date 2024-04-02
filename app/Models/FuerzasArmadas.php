<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuerzasArmadas extends Model
{
    use HasFactory;
    /* public $timestamps = false; */
    protected $fillable = [
        'id_usuarios',
        'Institucion',
        'Grado',
        'Antig',
        'Arm_Serv',
        'motivBaja'
    ];
}
