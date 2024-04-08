<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sspcnayContacto extends Connection2
{
    use HasFactory;

    protected $table = 'contactos';

    protected $fillable = ['id_personal', 'TelCel', 'TelCasa', 'TelAlt', 'Facebook', 'Twitter', 'Instagram', 'correo', 'tipo', 'relacion', 'statusCon'];
}

