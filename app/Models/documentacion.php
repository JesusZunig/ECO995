<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class documentacion extends Model
{
    use HasFactory;
    public $timestamps=false;  
    protected $fillable = [
            'folio_ine',
            'afore',
            'curp',
            'rfc_sin_homoclave',
            'homoclave_rfc',
            'seguro_social',
            'cartilla_militar',
            'no_pasaporte',
            'tiene_licencia',
            'tipo_licencia',
            'extranjero_documento',
            'img_ine',
            'img_curp',
            'img_cartilla_militar',
    ];
}
