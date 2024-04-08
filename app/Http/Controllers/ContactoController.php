<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use App\Models\sspcnayContacto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ContactoRequest;
use Illuminate\Contracts\Session\Session;
use Carbon\Carbon;
use Exception;
use App\Models\sspcnayPersonals;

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
    public function store(ContactoRequest $request)
    {
        try {
            $contacto = new Contacto();
            $contacto->id_usuarios = Auth::user()->id;
            $contacto->celular = $request->celular;
            $contacto->t_casa = $request->t_casa;
            $contacto->t_alterno = $request->t_alterno;
            $contacto->email = $request->email;
            $contacto->facebook = $request->facebook;
            $contacto->instagram = $request->instagram;
            $contacto->twitter = $request->twitter;
            $contacto->relacion = 'PERSONAL';
            $contacto->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $contacto->save();

            $id_personal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();

            $RegistroContacto = new sspcnayContacto();
            $RegistroContacto->id_personal = $id_personal->id;
            $RegistroContacto->TelCel = $request->celular;
            $RegistroContacto->TelCasa = $request->t_casa;
            $RegistroContacto->TelAlt = $request->t_alterno;
            $RegistroContacto->Facebook = $request->facebook;
            $RegistroContacto->Twitter = $request->twitter;
            $RegistroContacto->Instagram = $request->instagram;
            $RegistroContacto->correo = $request->email;
            $RegistroContacto->tipo = 'NO';
            $RegistroContacto->relacion = 'PERSONAL';
            $RegistroContacto->save();

            // cambiar rol al usuario para avanzar al siguiente menu
            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Contacto');
            $user->assignRole('Familiares');
            return redirect()->action('App\Http\Controllers\InicioController@index2');
        } catch (Exception $e) {
            return $e;
        }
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
        //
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
