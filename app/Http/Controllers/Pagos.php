<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Alumno;
use App\Http\Requests\pagoRequest;
use App\Models\User;
class Pagos extends Controller
{
    public function vista($id, $idpago = 0)
    {
        $pago = Pago::findOrNew($idpago);
        $pagos = Pago::where('id_alumno', $id)->get();
        $alumno = Alumno::find($id);
        $user = User::all();
        return view('vista.frmPagos', compact('pago', 'pagos', 'id', 'idpago', 'alumno', 'user'));
    }
    public function guardar(pagoRequest $request, $id, $idpago = 0)
    {
        $data = $request->all();
        $data['id_alumno'] = $id;

        Pago::updateOrCreate(['id' => $idpago], $data);

        if ($idpago == 0) {
            return redirect()->route('pago.vista', $id)->with('success', 'Registro guardado correctamente.');
        } else {
            return redirect()->route('pago.vista', $id)->with('act', 'Registro guardado correctamente.');
        }
    }
    public function delete($id, $idpago)
    {
        $pago = Pago::findOrFail($idpago);
        $pago->delete();

        return redirect()->route('pago.vista', $id)/* ->with('mensaje', 'Pago eliminado con éxito') */ ;
    }
}
