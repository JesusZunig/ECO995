<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;


    public $table = "alumno";

    protected $fillable = [
        'Nombre_Alumno',
        'Telefono',
        'Correo',
        'Nivel',
        'Fecha_Inscripcion'
    ];

    public function Pago()
    {
        return $this->hasMany(Pago::class, 'id_alumno', 'id');
    }

    public $timestamps = false;

}
