<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Clases extends Model
{
    use HasFactory;

    public $table = "clases";

    protected $fillable = [
        'Materias',
    ];

    public function persona(){
        return $this->belongsToMany(Persona::class, 'pivote','persona_id','clase_id');
    }
    
}
