<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\Domicilio;
use App\Models\sspcnaydomicilios;
use App\Models\sspcnayPersonals;
use App\Http\Requests\DomicilioRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;

class DomicilioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function create()
    {
        try {
            $estados = DB::table('catalogoestados')->select('*')->get();
            $municipios = DB::table('catalogomunicipios')->select('*')->get();
            return view('domicilio', compact('estados', 'municipios')); // enviar el formulario del domicilio personal
        } catch (Exception $e) {
            return $e;
        }
    }

    public function create2()
    {

        try {
            $estados = DB::table('catalogoestados')->select('*')->get();
            $municipios = DB::table('catalogomunicipios')->select('*')->get();
            $user = Auth::user()->id;
            $domFiscal = DB::table('domicilios')->select('id')->where('id_usuarios', '=', $user)->where('relacion', '=', 'PERSONAL')->first();
            if ($domFiscal == null) {
                $domFiscal = new domicilio();
                $domFiscal->id = 0;
            }
            return view('domicilioFiscal', compact('estados', 'municipios', 'domFiscal')); // enviar el formulario del domicilio personal
        } catch (Exception $e) {
            return $e;
        }


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DomicilioRequest $request)
    {

        try {
            $domicilio = new domicilio();
            $domicilio->id_usuarios = Auth::user()->id;
            $domicilio->estado = $request->estado;
            $domicilio->municipio = $request->municipio;
            $domicilio->localidad = $request->local;
            $domicilio->colonia = $request->colonia;
            $domicilio->calle = $request->calle;
            $domicilio->n_interior = $request->n_interior;
            $domicilio->n_exterior = $request->n_exterior;
            $domicilio->calle_1 = $request->calle_1;
            $domicilio->calle_2 = $request->calle_2;
            $domicilio->referencias_c = $request->referencias_c;
            $domicilio->coordenadas_x = $request->coordenadas_x;
            $domicilio->coordenadas_y = $request->coordenadas_y;
            $domicilio->codigo_postal = $request->codigo_postal;

            $domicilio->relacion = "Personal";
            $domicilio->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $domicilio->save();

            $id_personal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();


            $RegistroDomicilio = new sspcnaydomicilios();
            $RegistroDomicilio->id_personal = $id_personal->id;
            $RegistroDomicilio->estado = $request->estado;
            $RegistroDomicilio->municipio = $request->municipio;
            $RegistroDomicilio->local = $request->local;
            $RegistroDomicilio->colonia = $request->colonia;
            $RegistroDomicilio->calle1 = $request->calle;
            $RegistroDomicilio->entCalle1 = $request->calle_1;
            $RegistroDomicilio->entCalle2 = $request->calle_2;
            $RegistroDomicilio->referencia = $request->referencias_c;
            $RegistroDomicilio->cordX = $request->coordenadas_x;
            $RegistroDomicilio->cordY = $request->coordenadas_y;
            $RegistroDomicilio->cp = $request->codigo_postal;
            $RegistroDomicilio->nInterior = $request->n_interior;
            $RegistroDomicilio->nExterior = $request->n_exterior;
            $RegistroDomicilio->relacion = 'Personal';
            $RegistroDomicilio->save();



            // cambiar rol al usuario para avanzar al siguiente menu
            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Domicilio');
            $user->assignRole('Domicilio Fiscal');
            return redirect()->action('App\Http\Controllers\InicioController@index2');
        } catch (Exception $e) {
            return $e;
        }


    }

    public function store2(DomicilioRequest $request)
    {

        try {
            $domicilio = new domicilio();
            $domicilio->id_usuarios = Auth::user()->id;
            $domicilio->estado = $request->estado;
            $domicilio->municipio = $request->municipio;
            $domicilio->localidad = $request->local;
            $domicilio->colonia = $request->colonia;
            $domicilio->calle = $request->calle;
            $domicilio->n_interior = $request->n_interior;
            $domicilio->n_exterior = $request->n_exterior;
            $domicilio->calle_1 = $request->calle_1;
            $domicilio->calle_2 = $request->calle_2;
            $domicilio->referencias_c = $request->referencias_c;
            $domicilio->coordenadas_x = $request->coordenadas_x;
            $domicilio->coordenadas_y = $request->coordenadas_y;
            $domicilio->codigo_postal = $request->codigo_postal;
            $domicilio->relacion = "FISCAL";
            $domicilio->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $domicilio->save();

            $id_personal = sspcnayPersonals::where('ideAspi', '=', Auth::user()->user)->first();

            $RegistroDomicilio = new sspcnaydomicilios();
            $RegistroDomicilio->id_personal = $id_personal->id;
            $RegistroDomicilio->estado = $request->estado;
            $RegistroDomicilio->municipio = $request->municipio;
            $RegistroDomicilio->local = $request->local;
            $RegistroDomicilio->colonia = $request->colonia;
            $RegistroDomicilio->calle1 = $request->calle;
            $RegistroDomicilio->entCalle1 = $request->calle_1;
            $RegistroDomicilio->entCalle2 = $request->calle_2;
            $RegistroDomicilio->referencia = $request->referencias_c;
            $RegistroDomicilio->cordX = $request->coordenadas_x;
            $RegistroDomicilio->cordY = $request->coordenadas_y;
            $RegistroDomicilio->cp = $request->codigo_postal;
            $RegistroDomicilio->nInterior = $request->n_interior;
            $RegistroDomicilio->nExterior = $request->n_exterior;
            $RegistroDomicilio->relacion = 'Personal';
            $RegistroDomicilio->statusRelevan = '3';
            $RegistroDomicilio->save();

            // cambiar rol al usuario para avanzar al siguiente menu
            $id = Auth::user()->id;
            $user = User::find($id);
            $user->removeRole('Domicilio Fiscal');
            $user->assignRole('Contacto');
            return redirect()->action('App\Http\Controllers\InicioController@index2');

        } catch (Exception $e) {
            return $e;
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Domicilio $domicilio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Domicilio $domicilio)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Domicilio $domicilio)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Domicilio $domicilio)
    {
        //
    }

    public function consultar()
    {
        try {
            $id = $_POST['id'];

            $DomicilioFiscal = Domicilio::select('estado', 'municipio', 'localidad', 'colonia', 'calle', 'calle_1', 'calle_2', 'referencias_c', 'coordenadas_x', 'coordenadas_y', 'codigo_postal', 'n_interior', 'n_exterior')
                ->where('id', '=', $id)->where('relacion', '=', 'PERSONAL')->where('estatus', '=', 1)->first();
            return response()->json($DomicilioFiscal);
        } catch (Exception $e) {
            return $e;
        }
    }
}
