<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Familiares extends Model
{
    use HasFactory;
    public $table = 'familiares';
    //public $timestamps = false;
    protected $fillable = [
        'id_usuarios',
        'parentesco',
        'vive',
        'depende',
        'sexo',
        'name',
        'apellido_ma',
        'apellido_pa',
        'fecha_nac',
        'ocupacion_familiar',
        'antecedentes_penales',
        'motivo',
        'anexo',
    ];
}
