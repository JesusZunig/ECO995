<?php

namespace App\Http\Controllers;

use App\Models\Escolaridad;
use App\Models\sspcnayEstudios;
use App\Models\sspcnayPersonals;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use App\Http\Requests\EscolaridadRequest;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\NivelEstudio;

class EscolaridadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function save()
    {
        //
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $EstudiosPermitidos = NivelEstudio::select('NivEstudios')->get();
        return view('escolaridad', compact('EstudiosPermitidos')); // enviar el formulario de escolaridad
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EscolaridadRequest $request)
    {
        try {
            $escolaridad = new Escolaridad();
            $escolaridad->id_usuarios = Auth::user()->id;
            $escolaridad->nivel_de_estudio = $request->nivel_de_estudio;
            $escolaridad->proceso = $request->proceso;
            $escolaridad->nombre_escuela = $request->nombre_escuela;
            $escolaridad->direccion_escuela = $request->direccion_escuela;
            $escolaridad->fecha_inicio_escuela = $request->fecha_inicio_escuela;
            $escolaridad->fecha_terminacion = $request->fecha_terminacion;
            $escolaridad->titulo = $request->titulo;
            $escolaridad->documento_recibido = $request->documento_recibido;
            $escolaridad->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $escolaridad->save();

            $id_personal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();

            $RegistroEstudios = new sspcnayEstudios();
            $RegistroEstudios->id_personal = $id_personal->id;
            $RegistroEstudios->NivEst = $request->nivel_de_estudio;
            $RegistroEstudios->Proceso = $request->proceso;
            $RegistroEstudios->NomEsc = $request->nombre_escuela;
            $RegistroEstudios->DirecEsc = $request->direccion_escuela;
            $RegistroEstudios->IniEsc = $request->fecha_inicio_escuela;
            $RegistroEstudios->TerEsc = $request->fecha_terminacion;
            $RegistroEstudios->Titulo = $request->titulo;
            $RegistroEstudios->Cedula = "No Aplica";
            $RegistroEstudios->DocRec = $request->documento_recibido;
            $RegistroEstudios->save();

            // cambiar rol al usuario para avanzar al siguiente menu
            if ($request->boton == '1') {
                $id = Auth::user()->id;
                $user = User::find($id);
                $user->removeRole('Escolaridad');
                $user->assignRole('Idiomas');
                return redirect()->action('App\Http\Controllers\InicioController@index2');
            } else {
                $EstudiosPermitidos = NivelEstudio::select('NivEstudios')->get();
                return view('escolaridad', compact('EstudiosPermitidos'));
            }
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Escolaridad $escolaridad)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Escolaridad $escolaridad)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Escolaridad $escolaridad)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Escolaridad $escolaridad)
    {
        //
    }
}
