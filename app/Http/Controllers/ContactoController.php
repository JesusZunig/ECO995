<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ContactoRequest;
use Illuminate\Contracts\Session\Session;

class ContactoController extends Controller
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
        return view('contacto'); // enviar el formulario de contacto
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
    public function show(Contacto $contacto)
    {
        //
    }
    public function save(ContactoRequest $request)
    {
        $contacto = new Contacto();
        $contacto->id_usuarios = Auth::user()->id;
        $contacto->celular = $request->celular;
        $contacto->t_casa = $request->t_casa;
        $contacto->t_alterno = $request->t_alterno;
        $contacto->email = $request->email;
        $contacto->facebook = $request->facebook;
        $contacto->save();
        return redirect()->back();
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contacto $contacto)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contacto $contacto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contacto $contacto)
    {
        //
    }
}
