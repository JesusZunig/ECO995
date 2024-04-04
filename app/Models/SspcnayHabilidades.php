<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;


class SspcnayHabilidades extends Connection2
{
    use HasFactory;

    protected $table = 'habilidads';

    protected $fillable = [
        'FunOfiDom',
        'MaqOfiDom',
        'SoftDom',
        'Habilidad'
    ];
}
