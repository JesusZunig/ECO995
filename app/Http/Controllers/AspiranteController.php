<?php

namespace App\Http\Controllers;

use App\Models\aspirante;
use App\Models\sspcnayPersonals;
use App\Models\sspcnayAspirantes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Http\Requests\SolicitudRequest;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Validator;

class AspiranteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    public function estado()
    {
        try {
            $estados = DB::table('CatalogoEstados')->get();
            $respuesta = "<option value='0'>Seleccione</option>";
            foreach ($estados as $estado) {
                $respuesta .= "<option value='" . $estado->estado . "'>" . $estado->estado . "</option>";
            }
            ;
            $respuesta .= "<option value='1'>OTRO LUGAR</option>";
            echo json_encode($respuesta);
        } catch (Exception $e) {
            return $e;
        }
    }
    public function municipio()
    {
        try {
            $municipios = DB::table('CatalogoMunicipios')->select('municipio')->get();
            return response()->json($municipios);
        } catch (Exception $e) {
            return $e;
        }
    }
    public function localidad(Request $request)
    {
        $municipio = $_POST['municipio'];

        try {
            $localidades = DB::table('Catalogolocalidades')
                ->select('localidad')
                ->where('municipio', $municipio)
                ->get();

            return response()->json($localidades);
        } catch (Exception $e) {
            return $e;
        }
    }
    public function colonia(Request $request)
    {
        $localidad = $_POST['localidad'];

        try {
            $colonia = DB::table('colonias')
                ->select('colonia')
                ->where('localidad', $localidad)
                ->get();

            return response()->json($colonia);
        } catch (Exception $e) {
            return $e;
        }
    }

    public function create()
    {
        try {
            if (sspcnayAspirantes::where('id', '=', Auth::user()->user)->exists()) { // si existen datos en la base de CIPE
                $Datos = sspcnayAspirantes::where('id', '=', Auth::user()->user)->first();    // Traer el Dato
            } else {
                $Datos = new sspcnayAspirantes();
                $Datos->NomAsp = "";
                $Datos->ApePatAsp = "";
                $Datos->ApeMatAsp = "";
                $Datos->FecNac = "";
                $Datos->SexAsp = "0";
                $Datos->Curp = "";
            }
            return view('InfGenAsp', compact('Datos')); // enviar el formulario de informacion general del aspirante
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SolicitudRequest $request)
    {
        try {
            $dif = Carbon::now()->locale('es')->format('YmdHi');

            if ($request->img_usuario == "") {
                $file = "SinUser.png";
            } else {
                //almacenar la imagen
                $archivoaguardar = $request->file('img_usuario');
                $extension = $archivoaguardar->getClientOriginalExtension();
                $file = "User_" . Auth::user()->id . "_" . $request->name . "_" . $dif . "." . $extension; //nombre de archivo                 
            }
            // almacenar al aspirante localmente
            $aspirante = new Aspirante();
            $aspirante->nombre = $request->name;
            $aspirante->id_usuarios = Auth::user()->id;
            $aspirante->apellido_materno = $request->apellido_materno;
            $aspirante->apellido_paterno = $request->apellido_paterno;
            $aspirante->fecha_de_nacimiento = $request->fecha_de_nacimiento;
            $aspirante->estado_de_nacimiento = $request->estado_de_nacimiento;
            $aspirante->municipio_de_nacimiento = $request->MunNac;
            $aspirante->localidad_de_nacimiento = $request->LocNac;
            $aspirante->nacionalidad = $request->nacionalidad;
            $aspirante->peso = $request->peso;
            $aspirante->estatura = $request->estatura;
            $aspirante->sexo = $request->sexo;
            $aspirante->estatura = $request->estatura;
            $aspirante->tipo_de_sangre = $request->tipo_de_sangre;
            $aspirante->vive = $request->vive_estado;
            $aspirante->estado_civil = $request->estado_civil;
            $aspirante->indigena = $request->indigena;
            $aspirante->estatus = "1";
            $aspirante->foto = $file;
            $aspirante->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $aspirante->save();

            // almacenar al aspirante Remotamente
            $RegistroPersonal = new sspcnayPersonals();
            $RegistroPersonal->Nom = $request->name;
            $RegistroPersonal->ApePat = $request->apellido_paterno;
            $RegistroPersonal->ApeMat = $request->apellido_materno;
            $RegistroPersonal->FecNacPol = $request->fecha_de_nacimiento;
            $RegistroPersonal->EntNac = $request->estado_de_nacimiento;
            $RegistroPersonal->MunNac = $request->MunNac;
            $RegistroPersonal->LocNac = $request->LocNac;
            $RegistroPersonal->Nacionalidad = $request->nacionalidad;
            $RegistroPersonal->Peso = $request->peso;
            $RegistroPersonal->Estatura = $request->estatura;
            $RegistroPersonal->Sexo = $request->sexo;
            $RegistroPersonal->TipSan = $request->tipo_de_sangre;
            $RegistroPersonal->ViveCon = $request->vive_estado;
            $RegistroPersonal->EstCiv = $request->estado_civil;
            $RegistroPersonal->GrpInd = $request->indigena;
            $RegistroPersonal->foto = $file;
            $RegistroPersonal->statusPer = 0;
            $RegistroPersonal->ideAspi = Auth::user()->user;
            $RegistroPersonal->save();

            //almacenar la imagen localmente
            if (sspcnayAspirantes::where('id', '=', Auth::user()->user)->exists()) { // si existen datos en la base de CIPE
                $Datos = sspcnayAspirantes::where('id', '=', Auth::user()->user)->first();    // Traer el Dato
            } else {
                $Datos = new sspcnayAspirantes();
                $Datos->Curp = "Prueba";
            }
            $cadena = $Datos->Curp . "_" . $request->name . "_" . $request->apellido_materno . "_" . $request->apellido_paterno;
            $cadena = trim($cadena); // quitar espacios vacios
            $nomCompleto = str_replace(" ", "_", $cadena);
            $nombreCarpeta = $RegistroPersonal->id . "_" . $nomCompleto;
            if (!File::isDirectory('File/' . $nombreCarpeta)) { // sino existe la carpeta en la ruta 
                Storage::makeDirectory('File/' . $nombreCarpeta); // crear la carpeta del Aspirante   
            }
            //almacenar el nombre de la carpeta de almacenamiento Personal
            $aspirante->update([
                'CapAlmPer' => $nombreCarpeta
            ]);
            $RegistroPersonal->update([
                'CapAlmPer' => $nombreCarpeta
            ]);
            if ($request->img_usuario == "") {
                $file = "SinUser.png";
            } else {
                //almacenar la imagen
                $archivoaguardar = $request->file('img_usuario');
                $extension = $archivoaguardar->getClientOriginalExtension();
                $file = "User_" . Auth::user()->id . "_" . $request->name . "_" . $dif . "." . $extension; //nombre de archivo
                Storage::putFileAs('File/' . $nombreCarpeta . '/ImagenPersonal', $request->img_usuario, $file);
                Storage::disk('shared')->putFileAs($nombreCarpeta . '/ImagenPersonal', $request->img_usuario, $file); // nombre de carpeta en File de CIPE, el archivo, El nombre con el que se almacenara
            }

            // cambiar rol al usuario para avanzar al siguiente menu
            $id = Auth::user()->id;
            $user = User::find($id);
            // cambiar el status al aspirante Cipe para  registro
            $CambioStatusAspiranteSSPC = sspcnayAspirantes::where('id', '=', Auth::user()->user)->first();
            $CambioStatusAspiranteSSPC->update([
                'status' => 3
            ]);
            $user->removeRole('Datos Personales');
            $user->assignRole('Documentacion');
            return redirect()->action('App\Http\Controllers\InicioController@index2');
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(aspirante $aspirante)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(aspirante $aspirante)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, aspirante $aspirante)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(aspirante $aspirante)
    {
        //
    }
}
