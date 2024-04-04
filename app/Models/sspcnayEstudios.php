<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sspcnayEstudios extends Connection2
{
    use HasFactory;

    protected $table = 'estudios';

    protected $fillable = [
        'id_personal',
        'NivEst',
        'Proceso',
        'NomEsc',
        'DirecEsc',
        'IniEsc',
        'TerEsc',
        'Titulo',
        'Cedula',
        'DocRec',
        'CarrEscAct',
    ];
}
