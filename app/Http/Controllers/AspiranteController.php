<?php

namespace App\Http\Controllers;

use App\Models\aspirante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Http\Requests\SolicitudRequest;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;
use  Illuminate\Validation\Validator;

class AspiranteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    
    public function estado() {
        $estados = DB::table('catalogoestados')-> get();
        $respuesta = "<option value='0'>Seleccione</option>";
        foreach($estados as $estado){
            $respuesta .= "<option value='".$estado ->estado."'>".$estado->estado."</option>";
        };
        echo json_encode($respuesta);
    }
    public function municipio() {
        try {
            $municipios = DB::table('catalogomunicipios')->select('municipio')->get();
            return response()->json($municipios);
        } catch (Exception $e) {
            return $e;
        }
    }
    public function localidad(Request $request)
    {
        $municipio = $_POST['municipio'];

        try {
            $localidades = DB::table('catalogolocalidades')
                            ->select('localidad')
                            ->where('municipio',$municipio)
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
                            ->where('localidad',$localidad)
                            ->get();

            return response()->json($colonia);
        } catch (Exception $e) {
            return $e;
        }
    }
/*     public function localidad() {
        $municipio = $_POST['mpio'];
        try {
            $localidades = DB::table('catalogolocalidades')->select('localidad')->get();
                ->where("municipio","=", $municipio)
                ->get();
            return response()->json($localidades);
        } catch (Exception $o) {
            return $o;
        }
      
    } */
    /**
     * Show the form for creating a new resource.
     */
    public function guardar(SolicitudRequest $request){
        /* $data =$request->validate();
 */
        $aspirante = new Aspirante();
        $aspirante->nombre = $request->name;
        $aspirante->id_usuarios = Auth::user()->id;
        /* $aspirante-> tipo_de_usuario= $request->tipo_de_usuario; */
      /*   $aspirante -> password= $request->password;
        $aspirante -> email= $request->email; */
        $aspirante->apellido_materno = $request->apellido_materno;
        $aspirante->apellido_paterno = $request->apellido_paterno;
        $aspirante ->fecha_de_nacimiento= $request->fecha_de_nacimiento;
        $aspirante ->estado_de_nacimiento = $request->estado_de_nacimiento;
        $aspirante -> municipio_de_nacimiento= $request->municipio_de_nacimiento;
        $aspirante -> localidad_de_nacimiento= $request->localidad_de_nacimiento;
        $aspirante -> nacionalidad= $request->nacionalidad;
        $aspirante -> peso= $request->peso;
        $aspirante -> estatura=$request-> estatura;
        $aspirante -> sexo= $request->sexo;
        $aspirante -> estatura= $request->estatura;
        $aspirante -> tipo_de_sangre= $request->tipo_de_sangre;
        $aspirante -> vive= $request->vive_estado;
        $aspirante -> estado_civil= $request->estado_civil;
      /*   $aspirante -> estatus= $request->estatus; */
        $aspirante -> foto=$request->foto;
        $aspirante -> save();
        return redirect()-> back();
    }
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SolicitudRequest $request)
    {
        //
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
