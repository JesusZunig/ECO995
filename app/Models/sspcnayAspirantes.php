<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;


class sspcnayAspirantes extends Connection2
{
    use HasFactory;

    protected $table = 'aspirantes';

    protected $fillable = ['NomAsp', 'ApePatAsp', 'ApeMatAsp', 'TelAsp', 'SexAsp', 'FecNac', 'FecAsp', 'Curp', 'SolEmp', 'status', 'anexo'];
}














