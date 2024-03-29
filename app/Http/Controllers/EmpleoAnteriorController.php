<?php

namespace App\Http\Controllers;

use App\Models\EmpleoAnterior;
use Illuminate\Http\Request;
use App\Http\Requests\Empleo_AnteriorRequest;
use Illuminate\Support\Facades\Auth;

class EmpleoAnteriorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function save(Empleo_AnteriorRequest $request)
    {
        /*$empleo_anterior = new EmpleoAnterior();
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
        return redirect()->back();*/
    }
    /**
     * Show the form for creating a new resource.
     */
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
        return redirect()->back();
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
