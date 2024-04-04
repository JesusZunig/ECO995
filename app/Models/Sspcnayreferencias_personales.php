<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sspcnayreferencias_personales extends Connection2
{
    use HasFactory;

    protected $table = 'referencia_personales';

    protected $fillable = [
        'TipoRefPer',
        'NomRefPer',
        'DirRefPer',
        'TelRefPer',
        'OcuRefPer',
        'TiemCon'
    ];
}
