<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamiliaresRequest;
use App\Models\Contacto;
use App\Models\Domicilio;
use App\Models\Familiares;
use App\Models\sspcnayContacto;
use App\Models\sspcnaydomicilios;
use App\Models\sspcnayFamiliares;
use App\Models\sspcnayPersonals;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FamiliaresController extends Controller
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
        $numFamiliares = Familiares::where('id_usuarios', '=', Auth::user()->id)->count();
        $estados = DB::table('CatalogoEstados')->select('*')->get();
        $user = Auth::user()->id;
        $domFam = DB::table('domicilios')->select('id')->where('id_usuarios', '=', $user)->where('relacion', '=', 'PERSONAL')->first();
        if ($domFam == null) {
            $domFam = new domicilio();
            $domFam->id = 0;
        }

        return view('familiares', compact('estados', 'numFamiliares', 'domFam')); // enviar el formulario de los familiares, domicilio y contacto de los mismos. NO del Aspirante
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FamiliaresRequest $request)
    {
        try {
            $domicilio = new Domicilio();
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
            $domicilio->relacion = 'FAMILIAR';
            $domicilio->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $domicilio->save();

            $idDomicilio = $domicilio->id;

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
            $RegistroDomicilio->relacion = $request->parentesco;
            $RegistroDomicilio->save();
            $idDomCipe = $RegistroDomicilio->id;

            $contacto = new Contacto();
            $contacto->id_usuarios = Auth::user()->id;
            $contacto->celular = $request->celular;
            $contacto->t_casa = $request->t_casa;
            $contacto->t_alterno = $request->t_alterno;
            $contacto->email = $request->email;
            $contacto->facebook = $request->facebook;
            $contacto->instagram = $request->instagram;
            $contacto->twitter = $request->twitter;
            $contacto->relacion = 'FAMILIAR';
            $contacto->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $contacto->save();

            $idContacto = $contacto->id;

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
            $RegistroContacto->relacion = $request->parentesco;
            $RegistroContacto->save();
            $idContaCipe = $RegistroContacto->id;

            $familiares = new Familiares();
            $familiares->id_usuarios = Auth::user()->id;
            $familiares->parentesco = $request->parentesco;
            $familiares->depende = $request->depende;
            $familiares->vive = $request->vive;
            $familiares->sexo = $request->sexo;
            $familiares->name = $request->name;
            $familiares->apellido_ma = $request->apellido_ma;
            $familiares->apellido_pa = $request->apellido_pa;
            $familiares->fecha_nac = $request->fecha_nac;
            $familiares->ocupacion_familiar = $request->ocupacion_familiar;
            $familiares->antecedentes_penales = $request->antecedentes_penales;
            $familiares->motivo = $request->motivo;
            $familiares->anexo = $request->anexo;
            $familiares->id_domicilio = $idDomicilio;
            $familiares->id_contacto = $idContacto;
            $familiares->created_at = Carbon::now()->locale('es')->format('Y-m-d');
            $familiares->save();

            $RegistroFamiliar = new sspcnayFamiliares();
            $RegistroFamiliar->id_personal = $id_personal->id;
            $RegistroFamiliar->Parentesco = $request->parentesco;
            $RegistroFamiliar->PersDpn = $request->depende;
            $RegistroFamiliar->NomFam = $request->name;
            $RegistroFamiliar->ApePatFam = $request->apellido_ma;
            $RegistroFamiliar->ApeMatFam = $request->apellido_pa;
            $RegistroFamiliar->Estado = $request->vive;
            $RegistroFamiliar->FecNacFam = $request->fecha_nac;
            $RegistroFamiliar->SexoFam = $request->sexo;
            $RegistroFamiliar->OcupFam = $request->ocupacion_familiar;
            $RegistroFamiliar->AntePena = $request->antecedentes_penales;
            $RegistroFamiliar->Motivo = $request->motivo;
            $RegistroFamiliar->Anexo = $request->anexo;
            $RegistroFamiliar->id_domicilio = $idDomCipe;
            $RegistroFamiliar->id_contacto = $idContaCipe;
            $RegistroFamiliar->save();

            // cambiar rol al usuario para avanzar al siguiente menu
            $id = Auth::user()->id;
            $user = User::find($id);
            $numFamiliares = Familiares::where('id_usuarios', '=', Auth::user()->id)->count();

            if ($numFamiliares < 3) {
                $estados = DB::table('CatalogoEstados')->select('*')->get();
                $user = Auth::user()->id;
                $domFam = DB::table('domicilios')->select('id')->where('id_usuarios', '=', $user)->where('relacion', '=', 'PERSONAL')->first();
                if ($domFam == null) {
                    $domFam = new domicilio();
                    $domFam->id = 0;
                }
                return view('familiares', compact('estados', 'numFamiliares', 'domFam'));
            } else {
                $user->removeRole('Familiares');
                $user->assignRole('Escolaridad');
                return redirect()->action('App\Http\Controllers\InicioController@index2');
            }
        } catch (Exception $e) {
            return $e;
        }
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
