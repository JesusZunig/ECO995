<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    public $table = "persona";
   
    protected $fillable = [
        'nombre',
    ];

    //Relacion uno a uno
    public function Domicilio(){
        return $this->hasOne(Domicilio::class, "persona_id");
    }

    //Relacion muchos a muchos
    public function clase(){
        return $this->belongsToMany(Clases::class, 'pivote','persona_id','clase_id');
    }
}
