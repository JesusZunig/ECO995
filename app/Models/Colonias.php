<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colonias extends Model
{
    use HasFactory;

    protected $table = 'colonias';
    public $timestamps = false;
    protected $fillable = [
        'clave_municipio',
        'municipio',
        'tipo_colonia',
        'colonia',
        'localidad',
        'coordenada_x',
        'coordenada_y'
    ];
}
