<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Domicilio;
use App\Http\Requests\DomicilioRequest;
use Illuminate\Http\Request;
use Illuminate\Contracts\Session\Session;

class DomicilioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function save(DomicilioRequest $request)
    {

        $domicilio = new domicilio();
        $domicilio->id_usuarios = Auth::user()->id;
        $domicilio->Entidad_de_nacimiento = $request->Entidad_de_nacimiento;
        $domicilio->MuNa = $request->MuNa;
        $domicilio->localidad_de_nacimientos = $request->localidad_de_nacimientos;
        /* $domicilio->colonia = $request->colonia; */
        $domicilio->calle = $request->calle;
        /*  $domicilio->n_interior = $request->n_interior; */
        $domicilio->n_exterior = $request->n_exterior;
        $domicilio->calle_1 = $request->calle_1;
        $domicilio->calle_2 = $request->calle_2;
        $domicilio->referencias_c = $request->referencias_c;
        $domicilio->coordenadas_x = $request->coordenadas_x;
        $domicilio->coordenadas_y = $request->coordenadas_y;
        $domicilio->codigo_postal = $request->codigo_postal;
        $domicilio->save();
        return redirect()->back();
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('domicilio'); // enviar el formulario del domicilio personal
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
    public function show(Domicilio $domicilio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Domicilio $domicilio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Domicilio $domicilio)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Domicilio $domicilio)
    {
        //
    }
}
