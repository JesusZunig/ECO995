<?php

namespace App\Http\Controllers;

use App\Http\Requests\IdiomaRequest;
use App\Models\sspcnayIdiomas;
use App\Models\sspcnayPersonals;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\Idioma;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class IdiomaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function save(request $request)
    {
        //
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('idiomas'); // enviar el formulario de idiomas
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(IdiomaRequest $request)
    {
        //dd($request->boton);
        try {
            $idioma = new Idioma();
            $idioma->id_usuarios = Auth::user()->id;
            $idioma->estado_idioma_maneja = $request->estado_idioma_maneja;
            $idioma->estado_idioma = $request->estado_idioma;
            $idioma->nivel_idioma_h = $request->nivel_idioma_h;
            $idioma->nivel_idioma_e = $request->nivel_idioma_e;
            $idioma->nivel_idioma_l = $request->nivel_idioma_l;
            $idioma->certificacion = $request->certificacion;
            $idioma->certificacion_tipo = $request->certificacion_tipo;
            $idioma->fecha_certificacion = $request->fecha_certificacion;
            $idioma->anos_certificacion = $request->anos_certificacion;
            $idioma->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $idioma->save();

            $id_personal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();

            $RegistroIdioma = new sspcnayIdiomas();
            $RegistroIdioma->id_personal = $id_personal->id;
            $RegistroIdioma->idioma = $request->estado_idioma;
            $RegistroIdioma->NivHab = $request->nivel_idioma_h;
            $RegistroIdioma->NivEsc = $request->nivel_idioma_e;
            $RegistroIdioma->NivLeid = $request->nivel_idioma_l;
            $RegistroIdioma->save();

            // cambiar rol al usuario para avanzar al siguiente menu
            if ($request->boton == '1') {
                $id = Auth::user()->id;
                $user = User::find($id);
                $user->removeRole('Idiomas');
                $user->assignRole('Habilidades');
                return redirect()->action('App\Http\Controllers\InicioController@index2');
            } else {
                return view('idiomas');
            }
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Idioma $idioma)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Idioma $idioma)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Idioma $idioma)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Idioma $idioma)
    {
        //
    }
}
