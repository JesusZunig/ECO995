<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class SspcnayDocumentacion extends Connection2
{
    use HasFactory;
    protected $table = 'documentos';
    protected $fillable = [
        'id_personal ',
        'TipDoc',
        'fotoDoc',
        'CarAlmPer',
        'Ruta',
        'status',
        'aux',
    ];
}
