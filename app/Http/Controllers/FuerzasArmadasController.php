<?php

namespace App\Http\Controllers;

use App\Models\FuerzasArmadas;
use Illuminate\Http\Request;

class FuerzasArmadasController extends Controller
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
        return view('fuerzas_armadas'); // enviar el formulario de fuerzas armadas a las que a pertenecido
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
    public function show(FuerzasArmadas $fuerzasArmadas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FuerzasArmadas $fuerzasArmadas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FuerzasArmadas $fuerzasArmadas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FuerzasArmadas $fuerzasArmadas)
    {
        //
    }
}
