<?php

namespace App\Http\Controllers;

use App\Models\Habilidades;
use Illuminate\Http\Request;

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
    public function store(Request $request)
    {
        //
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
