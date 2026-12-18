<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
class UsuarioController extends Controller
{
    public function mostrar()
    {
        $usuarios = User::all();
        return view('vista.frmUsuario', compact('usuarios'));
    }


    public function guardar(Request $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->name,
            'usuario' => $request->usuario,
            'permisos' => $request->permisos,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        return redirect(RouteServiceProvider::HOME);
    }
}
