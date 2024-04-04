<?php

namespace App\Http\Controllers;

use App\Models\EmpleoAnterior;
use Illuminate\Http\Request;
use App\Http\Requests\Empleo_AnteriorRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Sspcnayempleo_anteriors;
use App\Models\sspcnayPersonals;

class EmpleoAnteriorController extends Controller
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
        return view('empleo_anterior'); // enviar el formulario de empleos anteriores
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Empleo_AnteriorRequest $request)
    {
        $empleo_anterior = new EmpleoAnterior();
        $empleo_anterior->id_usuarios = Auth::user()->id;
        $empleo_anterior->fecha_inicio = $request->fecha_inicio;
        $empleo_anterior->fecha_terminacion = $request->fecha_terminacion;
        $empleo_anterior->nombre_compania = $request->nombre_compania;
        $empleo_anterior->tel_compania = $request->tel_compania;
        $empleo_anterior->d_compania = $request->d_compania;
        $empleo_anterior->puesto = $request->puesto;
        $empleo_anterior->sueldo_inicial = $request->sueldo_inicial;
        $empleo_anterior->sueldo_final = $request->sueldo_final;
        $empleo_anterior->separacion = $request->separacion;
        $empleo_anterior->n_jefe = $request->n_jefe;
        $empleo_anterior->puesto_jefe = $request->puesto_jefe;
        $empleo_anterior->save();

        $idPersonal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();

        $RegistroEmpAnt = new Sspcnayempleo_anteriors();
        $RegistroEmpAnt->id_personal = $idPersonal->id;
        $RegistroEmpAnt->FecIniEmp = $request->fecha_inicio;
        $RegistroEmpAnt->FecTerEmp = $request->fecha_terminacion;
        $RegistroEmpAnt->NomCom = $request->nombre_compania;
        $RegistroEmpAnt->TelCom = $request->tel_compania;
        $RegistroEmpAnt->DirecCom = $request->d_compania;
        $RegistroEmpAnt->PuestoCom = $request->puesto;
        $RegistroEmpAnt->SueIniCom = $request->sueldo_inicial;
        $RegistroEmpAnt->SueFinCom = $request->sueldo_final;
        $RegistroEmpAnt->MotSepCom = $request->separacion;
        $RegistroEmpAnt->NomJefDir = $request->n_jefe;
        $RegistroEmpAnt->PuestoJefDir = $request->puesto_jefe;
        $RegistroEmpAnt->save();

        $id = Auth::user()->id;
        $user = User::find($id);
        $user->removeRole('Empleos Anteriores');
        $user->assignRole('Referencias Personales');
        return redirect()->action('App\Http\Controllers\InicioController@index2');
    }

    /**
     * Display the specified resource.
     */
    public function show(EmpleoAnterior $empleoAnterior)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmpleoAnterior $empleoAnterior)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmpleoAnterior $empleoAnterior)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmpleoAnterior $empleoAnterior)
    {
        //
    }
}
