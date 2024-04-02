<?php

namespace App\Http\Controllers;

use App\Models\Escolaridad;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\EscolaridadRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EscolaridadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function save()
    {
        //
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('escolaridad'); // enviar el formulario de escolaridad
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EscolaridadRequest $request)
    {
        $escolaridad = new Escolaridad();
        $escolaridad->id_usuarios = Auth::user()->id;
        $escolaridad->nivel_de_estudio = $request->nivel_de_estudio;
        $escolaridad->proceso = $request->proceso;
        $escolaridad->nombre_escuela = $request->nombre_escuela;
        $escolaridad->direccion_escuela = $request->direccion_escuela;
        $escolaridad->fecha_inicio_escuela = $request->fecha_inicio_escuela;
        $escolaridad->created_at = Carbon::now()->locale('es')->format('Y-m-d');
        $escolaridad->save();
        
        // cambiar rol al usuario para avanzar al siguiente menu
        $id = Auth::user()->id;
        $user = User::find($id);
        $user->removeRole('Escolaridad');
        $user->assignRole('Idiomas');
        return redirect()->action('App\Http\Controllers\InicioController@index2');
    }

    /**
     * Display the specified resource.
     */
    public function show(Escolaridad $escolaridad)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Escolaridad $escolaridad)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Escolaridad $escolaridad)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Escolaridad $escolaridad)
    {
        //
    }
}
