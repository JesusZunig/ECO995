<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\documentacionRequest;
use App\Models\documentacion;
use Illuminate\Http\Request;

class DocumentacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('documentacion'); // enviar el formulario de Documentacion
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
    public function show(documentacion $documentacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(documentacion $documentacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, documentacion $documentacion)
    {
        //
    }
    public function save(documentacionRequest $request)
    {

        $documentacions = new documentacion();
        $documentacions->id_usuarios = Auth::user()->id;
        $documentacions->folio_ine = $request->folio_ine;
        $documentacions->afore = $request->afore;
        $documentacions->curp = $request->curp;
        $documentacions->rfc_sin_homoclave = $request->rfc_sin_homoclave;
        $documentacions->homoclave_rfc = $request->homoclave_rfc;
        $documentacions->seguro_social = $request->seguro_social;
        $documentacions->cartilla_militar = $request->cartilla_militar;
        /*   $documentacions->no_pasaporte = $request->no_pasaporte; */
        $documentacions->tiene_licencia = $request->tiene_licencia;
        /*  $documentacions->img_ine = $request->img_ine;
    $documentacions->img_curp = $request->img_curp;
    $documentacions->img_cartilla_militar = $request->img_cartilla_militar; */
        $documentacions->save();
        return redirect()->back();
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(documentacion $documentacion)
    {
        //
    }
}
