<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sspcnayIdiomas extends Connection2
{
    use HasFactory;

    protected $table = 'idiomas';

    protected $fillable = [
        'id_personal',
        'idioma',
        'NivHab',
        'NivEsc',
        'NivLeid'
    ];
}
