<?php

namespace App\Http\Controllers;

use App\Models\Habilidades;
use Exception;
use Illuminate\Http\Request;
use App\Http\Requests\HabilidadesRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\SspcnayHabilidades;
use App\Models\sspcnayPersonals;

class HabilidadesController extends Controller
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
        return view('habilidades'); // enviar el formulario de habilidades personales
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HabilidadesRequest $request)
    {
        try {
            $registro = new Habilidades();
            $registro->id_usuarios = Auth::user()->id;
            $registro->funcion_que_domina = $request->funcion_que_domina;
            $registro->equipo_que_maneja = $request->equipo_que_maneja;
            $registro->software_que_maneja = $request->software_que_maneja;
            $registro->Habilidad_que_maneja = $request->Habilidad_que_maneja;
            $registro->save();

            $idPersonal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();
            $RegistroHab = new SspcnayHabilidades();
            $RegistroHab->id_personal = $idPersonal->id;
            $RegistroHab->FunOfiDom = $request->funcion_que_domina;
            $RegistroHab->MaqOfiDom = $request->equipo_que_maneja;
            $RegistroHab->SoftDom = $request->software_que_maneja;
            $RegistroHab->Habilidad = $request->Habilidad_que_maneja;
            $RegistroHab->save();

            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Habilidades');
            $user->assignRole('Empleos Anteriores');
            return redirect()->action('App\Http\Controllers\InicioController@index2');
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Habilidades $habilidades)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Habilidades $habilidades)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Habilidades $habilidades)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habilidades $habilidades)
    {
        //
    }
}
