<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;


class Sspcnayempleo_anteriors extends Connection2
{
    use HasFactory;

    protected $table = 'empleo_act_ants';

    protected $fillable = [
        'FecIniEmp',
        'FecTerEmp',
        'NomCom',
        'TelCom',
        'DirecCom',
        'PuestoCom',
        'SueIniCom',
        'SueFinCom',
        'MotSepCom',
        'NomJefDir',
        'PuestoJefDir'
    ];
}
