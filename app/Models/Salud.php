<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salud extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $fillable = [
        'estado_salud',
        'tipo_de_enfermedad',
        'cual_enfermedad',
        'dep_practica',
        'club_deportivo',
        'pasatiempo',
        'meta_de_vida',
    ];
}
