<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class sspcnaydomicilios extends Connection2
{
    use HasFactory;

    protected $table = 'domicilios';

    protected $fillable = [
        'id_personal',
        'estado',
        'municipio',
        'local',
        'colonia',
        'calle1',
        'entCalle1',
        'entCalle2',
        'referencia',
        'cordX',
        'cordY',
        'cp',
        'nInterior',
        'nExterior',
        'relacion',
        'statusRelevan',
    ];
}
