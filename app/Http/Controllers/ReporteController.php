<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use Carbon\Carbon;
use App\Models\Pago;
use App\Models\Alumno;

class ReporteController extends Controller
{
    public function vista()
    {
        return view('vista.reporte');
    }
    public function pagos(Request $request)
    {
        $fechaActual = Carbon::now();
        $fecha = $fechaActual->format('d/m/Y');
        $pagos = Pago::with('Alumno')->where('Mes_pagado', $request->Mes_pagado)->where('Anio_pagado', $request->anio)->where('Concepto_pago', 'Mensualidad')->get();
        $arreglo = [];
        $total = 0;
        $registros = 0;
        foreach ($pagos as $key => $value) {
            array_push($arreglo, ['folio' => $value->Folio, 'fecha' => $value->fecha_pago, 'alumno' => $value->Alumno->Nombre_Alumno, 'monto' => $value->Monto, 'formapago' => $value->Forma_pago, 'cobro' => $value->Quien_cobra]);
            $total = $total + $value->Monto;
            $registros++;
        }
        $pagos2 = Pago::with('Alumno')->where('Anio_pagado', $request->anio)->where('Concepto_pago', 'Inscripcion')->get();
        $arreglo2 = [];
        $total2 = 0;
        $registros2 = 0;
        foreach ($pagos2 as $key => $value) {
            array_push($arreglo2, ['folio2' => $value->Folio, 'fecha2' => $value->fecha_pago, 'alumno2' => $value->Alumno->Nombre_Alumno, 'monto2' => $value->Monto, 'formapago2' => $value->Forma_pago, 'cobro2' => $value->Quien_cobra]);
            $total2 = $total2 + $value->Monto;
            $registros2++;
        }
        $plantilla = Storage::path('Plantillas/Pagos del mes.docx');
        $template = new TemplateProcessor($plantilla);
        $template->setValue('fechaGen', $fecha);
        $template->setValue('mes', strtoupper($request->Mes_pagado));
        $template->setValue('anio', $request->anio);
        $template->setValue('total', $total);
        $template->setValue('total2', $total);
        $template->setValue('registro', $registros);
        $template->cloneRowAndSetValues('folio', $arreglo);
        $template->setValue('total4', $total2);
        $template->setValue('total3', $total2);
        $template->setValue('registro2', $registros2);
        $template->cloneRowAndSetValues('folio2', $arreglo2);
        $template->setValue('total5', $total2 + $total);
        $fileName = 'Pagos_del_mes_' . time() . '.docx'; // Nombre único
        $rutaDocumentosTemporales = storage_path('app/Temporales/');
        if (!File::exists($rutaDocumentosTemporales)) {
            File::makeDirectory($rutaDocumentosTemporales, 0755, true);
        }
        $tempFilePath = $rutaDocumentosTemporales . $fileName;
        $template->saveAs($tempFilePath);
        return response()->download($tempFilePath)->deleteFileAfterSend(true);
    }
    public function adeudos(Request $request)
    {
        $fechaActual = Carbon::now();
        $fecha = $fechaActual->format('d/m/Y');
        $meses = [
            'enero' => 1,
            'febrero' => 2,
            'marzo' => 3,
            'abril' => 4,
            'mayo' => 5,
            'junio' => 6,
            'julio' => 7,
            'agosto' => 8,
            'septiembre' => 9,
            'octubre' => 10,
            'noviembre' => 11,
            'diciembre' => 12
        ];
        $mes = mb_strtolower(trim($request->Mes_pagado), 'UTF-8');
        $numeroMes = $meses[$mes];
        $fechaConsulta = Carbon::create(
            $request->anio,
            $numeroMes,
            1
        );
        $fechaLimite = $fechaConsulta->copy()->addMonth()->startOfMonth();
        $Adeudo = Alumno::whereDate('Fecha_Inscripcion', '<', $fechaLimite);
        if ($request->Nivel != 'Todos') {
            $Adeudo->where('Nivel', $request->Nivel);
        }
        $Adeudo->whereDoesntHave('Pago', function ($query) use ($request) {
            $query->where('Mes_pagado', $request->Mes_pagado)
                ->where('Concepto_pago', 'Mensualidad')
                ->whereYear('fecha_pago', $request->anio);
        });
        $Adeudo = $Adeudo->get();
        $arreglo = [];
        $registros = 0;
        foreach ($Adeudo as $key => $value) {
            array_push($arreglo, ['nombre' => $value->Nombre_Alumno, 'telefono' => $value->Telefono, 'nivel' => $value->Nivel]);
            $registros++;
        }
        $plantilla = Storage::path('Plantillas/Alumnos con adeudo.docx');
        $template = new TemplateProcessor($plantilla);
        $template->setValue('fechaGen', $fecha);
        $template->setValue('mes', strtoupper($request->Mes_pagado));
        $template->setValue('anio', $request->anio);
        $template->setValue('nivelD', mb_strtoupper($request->Nivel));
        $template->cloneRowAndSetValues('nombre', $arreglo);
        $template->setValue('registro', $registros);
        $fileName = 'Alumnos_adeudos' . time() . '.docx'; // Nombre único
        $rutaDocumentosTemporales = storage_path('app/Temporales/');
        if (!File::exists($rutaDocumentosTemporales)) {
            File::makeDirectory($rutaDocumentosTemporales, 0755, true);
        }
        $tempFilePath = $rutaDocumentosTemporales . $fileName;
        $template->saveAs($tempFilePath);
        return response()->download($tempFilePath)->deleteFileAfterSend(true);
    }
}
