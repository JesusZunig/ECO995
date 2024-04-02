@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('Fuerzas.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Fuerzas Armadas</h3>
            </div>
            <div class="card-body">

                <div class="row">

                    <div class="col-sm-12 col-md-4 col-lg-2">
                        <label for="Institucion" class="form-label">Institucion:<span class="red">***</span></label>
                        <select class="form-select @error('Institucion') is-invalid @enderror" name="Institucion"
                            id="Institucion">
                            <option value="0">SELECCIONE</option>
                            @foreach ($institucion as $arm)
                                <option value="{{ $arm->InstitucionArmada }}">{{ $arm->InstitucionArmada }}</option>
                            @endforeach
                        </select>

                        @error('Institucion')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-4 col-lg-2">
                        <label for="Grado" class="form-label">Grado:<span class="red">***</span></label>
                        <select class="form-select @error('Grado') is-invalid @enderror" name="Grado" id="Grado">

                        </select>

                        @error('Grado')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-sm-12 col-md-4 col-lg-2">
                        <label for="Antig" class="form-label">Antiguedad:<span class="red">***</span></label>
                        <input class="form-control @error('Antig') is-invalid @enderror" type="number" id="Antig"
                            name="Antig" placeholder="2" value="{{ old('Antig') }}">

                        @error('Antig')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-sm-12 col-md-4 col-lg-3">
                        <label for="Arm_Serv" class="form-label">Armas/Servicio:</label>
                        <input class="form-control @error('Arm_Serv') is-invalid @enderror" type="text" id="Arm_Serv"
                            name="Arm_Serv" placeholder="Armas/Servicio" value="{{ old('Arm_Serv') }}"
                            onchange="acento(this,'Arm_Serv')" oninput="mayusculas(this);">

                        @error('Arm_Serv')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-sm-12 col-md-4 col-lg-3">
                        <label for="motivBaja" class="form-label">Motivo de baja:<span class="red">***</span></label>
                        <textarea name="motivBaja" id="motivBaja" cols="30" rows="2"
                            class="form-control @error('motivBaja') is-invalid @enderror" onchange="acento(this,'motivBaja')"
                            oninput="mayusculas(this);" placeholder="Baja">{{ old('motivBaja') }}</textarea>
                        @error('motivBaja')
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
                <li class="list-group-item list-group-item-danger">INSTITUCIÓN: Institución armada a la cual perteneció
                </li>
                <li class="list-group-item list-group-item-danger">GRADO: Nivel máximo que alcanzo dentro de la institución
                </li>
                <li class="list-group-item list-group-item-danger">ANTIGUEDAD: Años que estuvo dentro de la institución,
                    Rango: 1 a 50 años </li>
                <li class="list-group-item list-group-item-info">ARMAS/SERVICIOS: En que grupo pertenecio, en caso de haber
                    pertenecido </li>
                <li class="list-group-item list-group-item-danger">MOTIVO DE BAJA: Motivo por lo cual se dio de baja de la
                    institución a la cual perteneció</li>
            </ul>

        </div>
        <div class="card-footer">

        </div>
    </div>
@endsection
@section('scriptPropios')
    <script src="{{ asset('js/InstitucionesArmadas.js') }}"></script>
    <script src=" {{ asset('/js/texto.js') }}"></script>
@endsection
