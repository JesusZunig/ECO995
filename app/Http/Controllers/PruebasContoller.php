<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Persona;
use App\Models\Domicilio;

class PruebasContoller extends Controller
{
    public function OneToOne(){
        /* 
        RELACION UNO A UNO, PARA ACCEDER AL DATO DE DOMICILIO
        $persona = Persona::find(1);
        $domicilio = $persona->Domicilio; */

         /* 
         //RELACION UNO A UNO PARA QUE TAMBIEN SE INCLUYAN LOS DATOS DEL DOMICILIO
         $persona = Persona::
         with('Domicilio')
        ->where('id', 1)
        ->first(); */

        /* $domicilio = Domicilio::find(1);
        $persona = $domicilio->persona; 
         
        $domicilio = Domicilio::with('persona')
        ->where('id', 1)
        ->first();
        */

        dd($domicilio);
    }


    //relacion uno a muchos ONE-TO-MANY
    public function OneToMany()
    {
        /* 
        //UNO-MUCHOS 
        //Una categoria tiene muchos productos
        $categoria = Categoria::find(2);
        //Accede categoria a ese producto.
        $producto = $categoria->productos;

        //Carga los datos en las relaciones.
        //$categoria = Categoria::where('id',1)
        //->with('productos')
        //->get();

        dd($categoria); 
        */

        /* 
        //UNO A MUCHOS (INVERSA)
        //Este producto pertenece a una categoria.
        $producto = Producto::find(1);
        //accede producto a esa categoria
        $categoria = $producto->categoria;

        //Carga los datos en las relaciones.
        //$producto = Producto::with('categoria')
        //->where('id',1)
        //->get();

        dd($categoria);  
        */
    }

    public function ManyToMany(){
        $persona = Persona::find(1);
                    
        
        //$pivote = $persona->clase; //Una relacion de muchos a muchos.

        //$persona->clase()->attach([1,2,3]); //Lo que hace el metodo attach es una insersion a la tabla intermedia, con los valores foraneos de clase.

        //$persona->clase()->detach([1,3]); //Lo que hace es que la elimina la relacion que está dentro del corchete.

        //$persona->clase()->sync([1, 2, 3]); //Lo que hace es que me va agregar inserciones a la tabla pivote y no va a repetir foraneas (si ya habia una relacion con el 1, ya no va
        //intentar agregarla), además elimina las relaciones que no aparecen en el corchete.

        dd($persona->clase);
    }
}
