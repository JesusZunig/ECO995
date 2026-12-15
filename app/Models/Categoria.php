<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;
    public $table = "categorias";
   
    protected $fillable = [
        'name',
    ];

    //RELACION UNO A MUCHOS
    public function productos(){
         return $this->hasMany(Producto::class, "categorias_id");
    }//Una categoria puede tener muchos productos.
}
