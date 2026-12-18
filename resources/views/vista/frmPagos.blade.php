@extends('layouts.app')
@section('title', 'Control Pagos')

@section('head')
    <!-- CSS solo para este archivo -->
    {{-- <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">
@endsection

@section('contenedor')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('act'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('act') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Registro de pagos de {{ $alumno->Nombre_Alumno }}
        </div>

        <div class="card-body">



            <form action="{{ route('pago.guardar', [$id, $idpago]) }}" enctype="multipart/form-data" method="POST"
                onkeydown="return event.key !== 'Enter' || event.target.tagName === 'TEXTAREA' || (event.target.tagName === 'INPUT' && event.target.type === 'file');"
                class="mb-2">
                @csrf

                <div class="row">


                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">Folio</label>
                        <input type="text" class="form-control @error('Folio') is-invalid @enderror" id="Folio"
                            name="Folio" value="{{ old('Folio', $pago->Folio) }}">

                        @error('Folio')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">Fecha de pago</label>
                        <input type="date" class="form-control @error('fecha_pago') is-invalid @enderror" id="fecha_pago"
                            name="fecha_pago" value="{{ old('fecha_pago', $pago->fecha_pago) }}">

                        @error('fecha_pago')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">Concepto de pago</label>
                        <select name="Concepto_pago" id="Concepto_pago"
                            class="form-control @error('Concepto_pago') is-invalid @enderror">
                            <option value="Mensualidad"
                                {{ old('Concepto_pago', $pago->Concepto_pago) == 'Mensualidad' ? 'selected' : '' }}>
                                Mensualidad
                            </option>
                            <option value="Inscripcion"
                                {{ old('Concepto_pago', $pago->Concepto_pago) == 'Inscripcion' ? 'selected' : '' }}>
                                Inscripción
                            </option>
                        </select>

                        @error('Concepto_pago')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-1 col-md-4 col-sm-12">
                        <label class="form-label">Mes</label>
                        <select name="Mes_pagado" id="Mes_pagado"
                            class="form-control @error('Mes_pagado') is-invalid @enderror">
                            <option value="">Seleccionar</option>
                            <option value="Enero" {{ old('Mes_pagado', $pago->Mes_pagado) == 'Enero' ? 'selected' : '' }}>
                                Enero
                            </option>
                            <option value="Febrero"
                                {{ old('Mes_pagado', $pago->Mes_pagado) == 'Febrero' ? 'selected' : '' }}>
                                Febrero
                            </option>
                            <option value="Marzo" {{ old('Mes_pagado', $pago->Mes_pagado) == 'Marzo' ? 'selected' : '' }}>
                                Marzo
                            </option>
                            <option value="Abril" {{ old('Mes_pagado', $pago->Mes_pagado) == 'Abril' ? 'selected' : '' }}>
                                Abril
                            </option>
                            <option value="Mayo" {{ old('Mes_pagado', $pago->Mes_pagado) == 'Mayo' ? 'selected' : '' }}>
                                Mayo
                            </option>
                            <option value="Junio" {{ old('Mes_pagado', $pago->Mes_pagado) == 'Junio' ? 'selected' : '' }}>
                                Junio
                            </option>
                            <option value="Julio" {{ old('Mes_pagado', $pago->Mes_pagado) == 'Julio' ? 'selected' : '' }}>
                                Julio
                            </option>
                            <option value="Agosto"
                                {{ old('Mes_pagado', $pago->Mes_pagado) == 'Agosto' ? 'selected' : '' }}>
                                Agosto
                            </option>
                            <option value="Septiembre"
                                {{ old('Mes_pagado', $pago->Mes_pagado) == 'Septiembre' ? 'selected' : '' }}>
                                Septiembre
                            </option>
                            <option value="Octubre"
                                {{ old('Mes_pagado', $pago->Mes_pagado) == 'Octubre' ? 'selected' : '' }}>
                                Octubre
                            </option>
                            <option value="Noviembre"
                                {{ old('Mes_pagado', $pago->Mes_pagado) == 'Noviembre' ? 'selected' : '' }}>
                                Noviembre
                            </option>
                            <option value="Diciembre"
                                {{ old('Mes_pagado', $pago->Mes_pagado) == 'Diciembre' ? 'selected' : '' }}>
                                Diciembre
                            </option>
                        </select>

                        @error('Mes_pagado')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-1 col-md-4 col-sm-12">
                        <label class="form-label">Año pagado</label>
                        <input type="number" id="Anio_pagado" name="Anio_pagado" min="2000" max="2099"
                            step="1" placeholder="AAAA" required
                            class="form-control @error('Anio_pagado') is-invalid @enderror"
                            value="{{ old('Anio_pagado', $pago->Anio_pagado) }}">

                        @error('Anio_pagado')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-1 col-md-4 col-sm-12">
                        <label class="form-label">Monto</label>
                        <input type="number" class="form-control @error('Monto') is-invalid @enderror" id="Monto"
                            name="Monto" value="{{ old('Monto', $pago->Monto) }}">

                        @error('Monto')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <label class="form-label">Forma de Pago</label>
                        <select name="Forma_pago" id="Forma_pago"
                            class="form-control @error('Forma_pago') is-invalid @enderror">
                            <option value="">Seleccionar</option>
                            <option value="Efectivo"
                                {{ old('Forma_pago', $pago->Forma_pago) == 'Efectivo' ? 'selected' : '' }}>
                                Efectivo
                            </option>
                            <option value="Transferencia"
                                {{ old('Forma_pago', $pago->Forma_pago) == 'Transferencia' ? 'selected' : '' }}>
                                Transferencia
                            </option>
                        </select>

                        @error('Forma_pago')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">¿Quién cobra?</label>


                        <select name="Quien_cobra" id="Quien_cobra"
                            class="form-control @error('Quien_cobra') is-invalid @enderror">
                            @foreach ($user as $item)
                                <option value="{{ $item->name }}"
                                    {{ old('Forma_pago', $pago->Quien_cobra) == $item->name ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('Quien_cobra')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 d-flex flex-wrap justify-content-between mt-3">
                        <button type="button" class="btn btn-outline-info btn-lg" id="limpiar2">Limpiar</button>
                        @if ($idpago == 0)
                            <button type="submit" class="btn btn-outline-success btn-lg">Guardar</button>
                        @else
                            <button type="submit" class="btn btn-outline-warning btn-lg">Actualizar</button>
                        @endif

                    </div>

                </div>

            </form>

            <div class="divider"></div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                    <h1><b>Tabla de Pagos</b></h1>
                </div>

                <table id="DatosEnTabla" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>FOLIO</th>
                            <th>FECHA PAGO</th>
                            <th>CONCEPTO DE PAGO</th>
                            <th>MES</th>
                            <th>AÑO</th>
                            <th>MONTO</th>
                            <th>QUIEN COBRA</th>
                            <th>OPCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pagos as $registro)
                            <tr>
                                <td>{{ $registro->id }}</td>
                                <td>{{ $registro->Folio }}</td>
                                <td>{{ $registro->fecha_pago }}</td>
                                <td>{{ $registro->Concepto_pago }}</td>
                                <td>{{ $registro->Mes_pagado }}</td>
                                <td>{{ $registro->Anio_pagado }}</td>
                                <td>{{ $registro->Monto }}</td>
                                <td>{{ $registro->Quien_cobra }}</td>
                                <td>

                                    <div class="btn-group-vertical" role="group"
                                        aria-label="Basic mixed styles example">
                                        <a href="{{ route('pago.vista', [$id, $registro->id]) }}"
                                            class="btn btn-outline-warning">Editar</a>
                                    </div>
                                    <div class="btn-group-vertical" role="group2" aria-label="Vertical button group2">
                                        <form id="SoftDelete" class="eliminarform"
                                            action="{{ route('pago.delete', [$id, $registro->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>FOLIO</th>
                            <th>FECHA PAGO</th>
                            <th>CONCEPTO DE PAGO</th>
                            <th>MES</th>
                            <th>AÑO</th>
                            <th>MONTO</th>
                            <th>QUIEN COBRA</th>
                            <th>OPCIONES</th>
                        </tr>
                    </tfoot>
                </table>



            </div>

        </div>

        <div class="card-footer d-flex flex-wrap justify-content-between">
            <a href="{{ route('escritorio') }}" class="btn btn-outline-danger" id="salirT">Cancelar</a>
            <a href="{{ route('alumno.vista') }}" class="btn btn-outline-warning">Regresar</a>
        </div>

    </div>
@endsection

@section('scriptPropios')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src=" {{ asset('/js/scripts_Generales/DataTableS.js') }}"></script>
    <script src=" {{ asset('/js/scripts_Generales/Limpiar.js') }}"></script>
@endsection
