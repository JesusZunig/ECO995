<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaludRequest;
use App\Models\Salud;
use Illuminate\Http\Request;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;

class SaludController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function save(SaludRequest $request)
    {
        $salud = new Salud();
        $salud->id_usuarios = Auth::user()->id;
        $salud->tipo_de_enfermedad = $request->tipo_de_enfermedad;
        $salud->estado_salud = $request->estado_salud;
        $salud->cual_enfermedad = $request->cual_enfermedad;
        $salud->dep_practica = $request->dep_practica;
        $salud->pasatiempo = $request->pasatiempo;
        $salud->meta_de_vida = $request->meta_de_vida;
        $salud->save();
        return redirect()->back();
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('salud'); // enviar el formulario de estado de salud y habitos
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
