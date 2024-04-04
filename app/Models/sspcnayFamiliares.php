<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sspcnayFamiliares extends Connection2
{
    use HasFactory;

    protected $table = 'familiares';
    protected $fillable = [
        'id_personal',
        'Parentesco',
        'PersDpn',
        'NomFam',
        'ApePatFam',
        'ApeMatFam',
        'Estado',
        'FecNacFam',
        'SexoFam',
        'OcupFam',
        'AntePena',
        'Motivo',
        'Anexo',
    ];
}
