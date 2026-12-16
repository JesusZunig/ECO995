@extends('layouts.app')
@section('title', 'Reportes')

@section('head')
    <!-- CSS solo para este archivo -->
    {{-- <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}"> --}}

@endsection

@section('contenedor')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Generación de reportes
        </div>

        <div class="card-body">

            <form action="{{ route('reporte.pagos') }}" enctype="multipart/form-data" method="POST"
                onkeydown="return event.key !== 'Enter' || event.target.tagName === 'TEXTAREA' || (event.target.tagName === 'INPUT' && event.target.type === 'file');"
                class="mb-2">
                @csrf

                <div class="row align-items-end">

                    <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
                        <h2>Reporte de Pagos del mes </h2>
                    </div>


                    <div class="col-lg-1 col-md-4 col-sm-12">
                        <label class="form-label">Mes</label>
                        <select name="Mes_pagado" id="Mes_pagado" class="form-control">
                            <option value="Enero">
                                Enero
                            </option>
                            <option value="Febrero">
                                Febrero
                            </option>
                            <option value="Marzo">
                                Marzo
                            </option>
                            <option value="Abril">
                                Abril
                            </option>
                            <option value="Mayo">
                                Mayo
                            </option>
                            <option value="Junio">
                                Junio
                            </option>
                            <option value="Julio">
                                Julio
                            </option>
                            <option value="Agosto">
                                Agosto
                            </option>
                            <option value="Septiembre">
                                Septiembre
                            </option>
                            <option value="Octubre">
                                Octubre
                            </option>
                            <option value="Noviembre">
                                Noviembre
                            </option>
                            <option value="Diciembre">
                                Diciembre
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-1 col-md-4 col-sm-12">
                        <label class="form-label">Año</label>
                        <input type="number" id="anio" name="anio" min="2000" max="2099" step="1"
                            placeholder="AAAA" required class="form-control">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <button type="submit" class="btn btn-outline-success btn-lg">Generar Reporte</button>
                    </div>


                </div>
            </form>

            <form action="{{ route('reporte.adeudos') }}" enctype="multipart/form-data" method="POST"
                onkeydown="return event.key !== 'Enter' || event.target.tagName === 'TEXTAREA' || (event.target.tagName === 'INPUT' && event.target.type === 'file');"
                class="mb-2">
                @csrf

                <div class="row align-items-end">
                    <div class="divider"></div>

                    <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
                        <h2>Reporte de Alumnos con adeudo </h2>
                    </div>


                    <div class="col-lg-1 col-md-4 col-sm-12">
                        <label class="form-label">Mes</label>
                        <select name="Mes_pagado" id="Mes_pagado" class="form-control">
                            <option value="Enero">
                                Enero
                            </option>
                            <option value="Febrero">
                                Febrero
                            </option>
                            <option value="Marzo">
                                Marzo
                            </option>
                            <option value="Abril">
                                Abril
                            </option>
                            <option value="Mayo">
                                Mayo
                            </option>
                            <option value="Junio">
                                Junio
                            </option>
                            <option value="Julio">
                                Julio
                            </option>
                            <option value="Agosto">
                                Agosto
                            </option>
                            <option value="Septiembre">
                                Septiembre
                            </option>
                            <option value="Octubre">
                                Octubre
                            </option>
                            <option value="Noviembre">
                                Noviembre
                            </option>
                            <option value="Diciembre">
                                Diciembre
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-1 col-md-4 col-sm-12">
                        <label class="form-label">Año</label>
                        <input type="number" id="anio" name="anio" min="2000" max="2099" step="1"
                            placeholder="AAAA" required class="form-control">
                    </div>

                    <div class="col-lg-1 col-md-4 col-sm-12">
                        <label class="form-label">Nivel</label>
                        <select name="Nivel" id="Nivel" class="form-control">
                            <option value="Todos">Todos</option>
                            <option value="Basico">Básico</option>
                            <option value="Intermedio">Intermedio</option>
                            <option value="Avanzado">Avanzado</option>
                        </select>

                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <button type="submit" class="btn btn-outline-success btn-lg">Generar Reporte</button>
                    </div>

                </div>
            </form>

        </div>

        <div class="card-footer d-flex flex-wrap justify-content-between">
            <a href="{{ route('escritorio') }}" class="btn btn-outline-danger" id="salirT">Cancelar</a>
        </div>

    </div>
@endsection

@section('scriptPropios')

@endsection
