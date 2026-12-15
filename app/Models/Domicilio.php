<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domicilio extends Model
{
    use HasFactory;

    public $table = "domicilios";
   
    protected $fillable = [
        'persona_id',
        'domicilio'
    ];

    public function persona()
    {
          return $this->belongsTo(Persona::class,'id');
    
    }
}
