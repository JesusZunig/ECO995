@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('empleo.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>EMPLEO ANTERIOR O ACTUAL</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-3 col-lg-2">
                        <label for="fecha_inicio" class="form-label">Fecha de Inicio:<span class="red">***</span></label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio"
                            class="form-control @error('fecha_inicio') is-invalid @enderror"
                            value="{{ old('fecha_inicio') }}">

                        @error('fecha_inicio')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-2">
                        <label for="fecha_terminacion" class="form-label">Fecha de termino:<span
                                class="red">***</span></label>
                        <input type="date" name="fecha_terminacion" id="fecha_terminacion"
                            class="form-control @error('fecha_terminacion') is-invalid @enderror"
                            value="{{ old('fecha_terminacion') }}">

                        @error('fecha_terminacion')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-4 col-lg-3">
                        <label for="nombre_compania" class="form-label">Nombre de la Compañia:<span
                                class="red">***</span></label>
                        <input type="text" name="nombre_compania" id="nombre_compania"
                            class="form-control @error('nombre_compania') is-invalid @enderror"
                            value="{{ old('nombre_compania') }}" onchange="acento(this,'nombre_compania')"
                            oninput="mayusculas(this);">

                        @error('nombre_compania')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="tel_compania" class="form-label">Núm. tel de la compañia:</label>
                        <input type="text" name="tel_compania" id="tel_compania"
                            class="form-control @error('tel_compania') is-invalid @enderror" placeholder="6245105103"
                            value="{{ old('tel_compania') }}">

                        @error('tel_compania')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="d_compania" class="form-label">Dirección de la compañia:</label>
                        <input type="text" name="d_compania" id="d_compania"
                            class="form-control @error('d_compania') is-invalid @enderror"
                            placeholder="Av. solo, Col X, Cdad X, Est X, CP 54321." value="{{ old('d_compania') }}"
                            onchange="acento(this,'d_compania')" oninput="mayusculas(this);">

                        @error('d_compania')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-2">
                        <label for="puesto" class="form-label">Puesto Desempeñado:<span class="red">***</span></label>
                        <input type="text" name="puesto" id="puesto"
                            class="form-control @error('puesto') is-invalid @enderror" value="{{ old('puesto') }}"
                            onchange="acento(this,'puesto')" oninput="mayusculas(this);">

                        @error('puesto')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-2">
                        <label for="sueldo_inicial" class="form-label">Sueldo Inicial:</label>
                        <input type="text" name="sueldo_inicial" id="sueldo_inicial"
                            class="form-control @error('sueldo_inicial') is-invalid @enderror" placeholder="Números enteros"
                            value="{{ old('sueldo_inicial') }}">

                        @error('sueldo_inicial')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-2">
                        <label for="sueldo_final" class="form-label">Sueldo Final:</label>
                        <input type="text" name="sueldo_final" id="sueldo_final"
                            class="form-control @error('sueldo_final') is-invalid @enderror" placeholder="Números enteros"
                            value="{{ old('sueldo_final') }}">

                        @error('sueldo_final')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>


                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="separacion" class="form-label">Motivo de Separación:</label>
                        <input type="text" name="separacion" id="separacion"
                            class="form-control @error('separacion') is-invalid @enderror"
                            placeholder="Finalizacion del contrato" value="{{ old('separacion') }}"
                            onchange="acento(this,'separacion')" oninput="mayusculas(this);">

                        @error('separacion')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="n_jefe" class="form-label">Nombre del Jefe (Anterior):<span
                                class="red">***</span></label>
                        <input type="text" name="n_jefe" id="n_jefe"
                            class="form-control @error('n_jefe') is-invalid @enderror"
                            placeholder="Lucía Rodríguez Ramos Aguiar" value="{{ old('n_jefe') }}"
                            onchange="acento(this,'n_jefe')" oninput="mayusculas(this);">

                        @error('n_jefe')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="puesto_jefe" class="form-label">Puesto del jefe:</label>
                        <input type="text" name="puesto_jefe" id="puesto_jefe"
                            class="form-control @error('puesto_jefe') is-invalid @enderror" placeholder="Lider de linea"
                            value="{{ old('puesto_jefe') }}" onchange="acento(this,'puesto_jefe')"
                            oninput="mayusculas(this);">

                        @error('puesto_jefe')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex bd-highlight">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <button type="submit" class="mb-2 mr-2 btn btn-success">Almacenar Informacion</button>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-6 text-end">
                    <a href="{{ route('dashboard.index2') }}" class="btn btn-outline-danger" id="salirT">Cancelar y
                        Salir</a>
                </div>
            </div>
        </div>
    </form>

    <br>
    <div class="card">
        <div class="card-header">
            <h3>Informacion de Llenado <span class="red">***</span></h3>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item list-group-item-danger">FECHA DE INICIO: Fecha aproximada del inicio de sus
                    labores</li>
                <li class="list-group-item list-group-item-danger">FECHA DE TERMINO: Fecha aproximada del final de sus
                    labores
                </li>
                <li class="list-group-item list-group-item-danger">NOMBRE DE LA COMPAÑIA: Nombre de la empresa</li>
                <li class="list-group-item list-group-item-info">NUMERO DE TELEFONO DE LA COMPAÑIA: Número de la empresa,
                    si es que tiene </li>
                <li class="list-group-item list-group-item-info">DIRECCIÓN DE LA COMPAÑIA: Deberá incluir; calle, núm
                    ext., núm int (si
                    fuera el caso), colonia, código postal, muninicipio y entidad</li>
                <li class="list-group-item list-group-item-danger">PUESTO DESEMPEÑADO: Puesto que tenias antes de salirse
                    de la empresa</li>
                <li class="list-group-item list-group-item-info">SUELDO INICIAL: Sueldo aproximado con el que entro en el
                    primer día</li>
                <li class="list-group-item list-group-item-info">SUELDO FINAL: Sueldo aproximado con el que salio </li>
                <li class="list-group-item list-group-item-info">MOTIVO DE SEPARACIÓN: Razón por lo cual ya no trabaja
                    ahí</li>
                <li class="list-group-item list-group-item-danger">NOMBRE DEL JEFE: Nombre completo de su jefe inmediato
                </li>
                <li class="list-group-item list-group-item-info">PUESTO DEL JEFE: Puesto que tiene su antiguo jefe</li>
            </ul>

        </div>
        <div class="card-footer">

        </div>
    </div>
@endsection
@section('scriptPropios')
    <script src=" {{ asset('/js/texto.js') }}"></script>
@endsection
