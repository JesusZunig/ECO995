<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;


class Sspcnayfuerzas_armadas extends Connection2
{
    use HasFactory;

    protected $table = 'fuerza_armadas';

    protected $fillable = [
        'Institucion',
        'Grado',
        'Antig',
        'Arm_Serv',
        'motivBaja'
    ];
}
