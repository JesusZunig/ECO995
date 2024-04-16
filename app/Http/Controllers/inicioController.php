<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class InicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id = Auth::user()->id;
        $usuario = User::find($id); //SELECCIONA LOS ASPIRANTES DE STATUS 1
        //$ubicacion = "inicio";
        $roles = $usuario->getRoleNames();
        return view('dashboard', compact('usuario', 'roles')); // regresar la informacion al escritorio para identificarlo
    }
    public function index2()
    {
        $id = Auth::user()->id;
        $usuario = User::find($id);
        //$ubicacion = "alto";
        $roles = $usuario->getRoleNames();
        return view('dashboard', compact('usuario', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function cambiarPermiso($id)
    {
        //$ubicacion = "iniciado";
        $user = User::find($id);
        $user->removeRole('SinPrivilegios');
        $user->assignRole('Datos Personales');
        $usuario = User::find($id);
        $roles = $usuario->getRoleNames();
        return view('dashboard', compact('usuario', 'roles'));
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
