<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamiliaresRequest;
use App\Models\Contacto;
use App\Models\Domicilio;
use App\Models\Familiares;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FamiliaresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $estados = DB::table('catalogoestados')->select('*')->get();
        return view('familiares', compact('estados')); // enviar el formulario de los familiares, domicilio y contacto de los mismos. NO del Aspirante
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FamiliaresRequest $request)
    {
        $familiares = new Familiares();
        $familiares->id_usuarios = Auth::user()->id;
        $familiares->parentesco = $request->parentesco;
        $familiares->depende = $request->depende;
        $familiares->estado = $request->estado;
        $familiares->sexo = $request->sexo;
        $familiares->name = $request->name;
        $familiares->apellido_ma = $request->apellido_ma;
        $familiares->apellido_pa = $request->apellido_pa;
        $familiares->fecha_nac = $request->fecha_nac;
        $familiares->ocupacion_familiar = $request->ocupacion_familiar;
        $familiares->antecedentes_penales = $request->antecedentes_penales;
        $familiares->motivo = $request->motivo;
        $familiares->anexo = $request->anexo;
        $familiares->save();

        $domicilio = new Domicilio();
        $domicilio->id_usuarios = Auth::user()->id;
        $domicilio->Entidad_de_nacimiento = $request->Entidad_de_nacimiento;
        if ($request->MuNa == "") {
            $domicilio->MuNa = $request->MunNac;
        } else {
            $domicilio->MuNa = $request->MuNa;
        }
        if ($request->localidad_de_nacimientos == "") {
            $domicilio->localidad_de_nacimientos = $request->LocNac;
        } else {
            $domicilio->localidad_de_nacimientos = $request->localidad_de_nacimientos;
        }
        /* $domicilio->colonia = $request->colonia; */
        $domicilio->calle = $request->calle;
        $domicilio->n_interior = $request->n_interior;
        $domicilio->n_exterior = $request->n_exterior;
        $domicilio->calle_1 = $request->calle_1;
        $domicilio->calle_2 = $request->calle_2;
        $domicilio->referencias_c = $request->referencias;
        $domicilio->coordenadas_x = $request->coordenadas_x;
        $domicilio->coordenadas_y = $request->coordenadas_y;
        $domicilio->codigo_postal = $request->codigo_postal;
        $domicilio->save();

        $contacto = new Contacto();
        $contacto->id_usuarios = Auth::user()->id;
        $contacto->celular = $request->celular;
        $contacto->t_casa = $request->t_casa;
        $contacto->t_alterno = $request->t_alterno;
        $contacto->email = $request->email;
        $contacto->facebook = $request->facebook;
        $contacto->instagram = $request->instagram;
        $contacto->twitter = $request->twitter;
        $contacto->save();

        // cambiar rol al usuario para avanzar al siguiente menu
        $id = Auth::user()->id;
        $user = User::find($id);
        $user->removeRole('Familiares');
        $user->assignRole('Escolaridad');
        return redirect()->action('App\Http\Controllers\InicioController@index2');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
