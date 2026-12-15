<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;
    public $table ="productos";

    protected $fillable =[
        "name",
        "price",
        "categorias_id"
    ];

    //Relación uno a muchos inversa.
    public function categoria()
    {
        return $this->belongsTo(Categoria::class,'id');
    } //Cada producto pertenece a una categoria
        
}
