<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    use HasFactory;
    //public $timestamps=false;  
    protected $fillable =[
        'celular',
        't_casa',
        't_alterno',
        'email',
        'facebook',
        'instagram',
        'twiter',
        'relacion',
        'statusCon'
    ];
}
