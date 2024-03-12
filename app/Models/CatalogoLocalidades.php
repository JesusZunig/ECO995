<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogoLocalidades extends Model
{
    use HasFactory;

    protected $table = 'catalogolocalidades';
    public $timestamps = false;
    protected $fillable = [
        'municipio',
        'localidad',
        'latitud',
        'longitud',
        'clave_localidad'
    ];
}
