<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaludRequest;
use App\Models\sspcnayPersonals;
use App\Models\Salud;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;

class SaludController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function create()
    {
        try {
            return view('salud'); // enviar el formulario de estado de salud y habitos
        } catch (Exception $e) {
            return $e;
        }

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaludRequest $request)
    {

        try {
            $salud = new Salud();
            $salud->id_usuarios = Auth::user()->id;
            $salud->tipo_de_enfermedad = $request->tipo_de_enfermedad;
            $salud->estado_salud = $request->estado_salud;
            $salud->cual_enfermedad = $request->cual_enfermedad;
            $salud->dep_practica = $request->dep_practica;
            $salud->club_deportivo = $request->club_deportivo;
            $salud->pasatiempo = $request->pasatiempo;
            $salud->meta_de_vida = $request->meta_de_vida;
            // $salud->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $salud->save();

            $ideUser = Auth::user()->user;

            $ide = sspcnayPersonals::where('ideAspi', '=', $ideUser)->first();

            $ide->update([
                'EstSalud' => $request->estado_salud,
                'EC' => $request->cual_enfermedad,
                'PracDep' => $request->dep_practica,
                'ClubSD' => $request->club_deportivo,
                'Pasatiempo' => $request->pasatiempo,
                'MetaVida' => $request->meta_de_vida,
            ]);

            // cambiar rol al usuario para avanzar al siguiente menu
            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Salud y Habitos');
            $user->assignRole('Domicilio');
            return redirect()->action('App\Http\Controllers\InicioController@index2');
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Salud $salud)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Salud $salud)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Salud $salud)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salud $salud)
    {
        //
    }
}
