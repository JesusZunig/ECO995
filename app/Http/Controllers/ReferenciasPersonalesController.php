<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReferenciasPersonalesRequest;
use App\Models\ReferenciasPersonales;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Sspcnayreferencias_personales;
use App\Models\sspcnayPersonals;
use Exception;

class ReferenciasPersonalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function save(Request $request)
    {
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $registrados = ReferenciasPersonales::where('id_usuarios', '=', Auth::user()->id)->count();
        return view('referencias', compact('registrados')); // enviar el formulario de referencias personales
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReferenciasPersonalesRequest $request)
    {
        try {

            $referenciasPersonales = new ReferenciasPersonales();
            $referenciasPersonales->id_usuarios = Auth::user()->id;
            $referenciasPersonales->parentesco = $request->parentesco;
            $referenciasPersonales->nombre_p = $request->nombre_p;
            $referenciasPersonales->domicilio_p = $request->domicilio_p;
            $referenciasPersonales->telefono_p = $request->telefono_p;
            $referenciasPersonales->ocupacion_p = $request->ocupacion_p;
            $referenciasPersonales->conocerlo = $request->conocerlo;
            $referenciasPersonales->save();

            $idPersonal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();
            $RegistroRefPer = new Sspcnayreferencias_personales();
            $RegistroRefPer->id_personal = $idPersonal->id;
            $RegistroRefPer->TipoRefPer = $request->parentesco;
            $RegistroRefPer->NomRefPer = $request->nombre_p;
            $RegistroRefPer->DirRefPer = $request->domicilio_p;
            $RegistroRefPer->TelRefPer = $request->telefono_p;
            $RegistroRefPer->OcuRefPer = $request->ocupacion_p;
            $RegistroRefPer->TiemCon = $request->conocerlo;
            $RegistroRefPer->save();

            $registrados = ReferenciasPersonales::where('id_usuarios', '=', Auth::user()->id)->count();
            if ($registrados >= 3) {
                $id = Auth::user()->id;
                $user = User::find($id);
                $user->removeRole('Referencias Personales');
                $user->assignRole('Fuerzas Armadas');
                return redirect()->action('App\Http\Controllers\InicioController@index2');
            } else {
                return view('referencias', compact('registrados'));
            }
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ReferenciasPersonales $referenciasPersonales)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReferenciasPersonales $referenciasPersonales)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReferenciasPersonales $referenciasPersonales)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReferenciasPersonales $referenciasPersonales)
    {
        //
    }
}
