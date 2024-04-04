@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('Referencias.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Referencias Personales:  <span class="red">{{$registrados}}</span>, deben ser 3 </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="parentesco" class="form-label">Parentesco<span class="red">***</span></label><br>
                        <select name="parentesco" id="parentesco"
                            class="form-select @error('parentesco') is-invalid @enderror">
                            <option value="0">SELECCIONE</option>
                            <option value="AMIGO">AMIGO</option>
                            <option value="PROFESOR">PROFESOR</option>
                            <option value="EXCOMPAÑAERO DE TRABAJO">EXCOMPAÑAERO DE TRABAJO</option>
                            <option value="EXCOMPAÑAERO DE ESTUDIOS">EXCOMPAÑAERO DE ESTUDIOS</option>
                            <option value="LIDER DE UNA ORGANIZACIÓN">LIDER DE UNA ORGANIZACIÓN</option>
                            <option value="VECINO">VECINO</option>
                            <option value="1">OTRO</option>
                        </select>

                        @error('parentesco')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="nombre_p" class="form-label">Nombre Completo:<span class="red">***</span></label>
                        <input type="text" name="nombre_p" id="nombre_p"
                            class="form-control @error('nombre_p') is-invalid @enderror" value="{{ old('nombre_p') }}"
                            onchange="acento(this,'nombre_p')" oninput="mayusculas(this);"
                            placeholder="Francisco Javier Rodriguez Medina">

                        @error('nombre_p')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="domicilio_p" class="form-label">Domicilio:</label>
                        <input type="text" name="domicilio_p" id="domicilio_p"
                            placeholder="Avelina 124, 2 de Mayo, 63175 Tepic, Nay."
                            class="form-control @error('domicilio_p') is-invalid @enderror" value="{{ old('domicilio_p') }}"
                            onchange="acento(this,'domicilio_p')" oninput="mayusculas(this);">

                        @error('domicilio_p')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="telefono_p" class="form-label">Teléfono:<span class="red">***</span></label>
                        <input type="text" name="telefono_p" id="telefono_p"
                            class="form-control @error('telefono_p') is-invalid @enderror" placeholder="2949202103"
                            value="{{ old('telefono_p') }}">

                        @error('telefono_p')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="ocupacion_p" class="form-label">Ocupacion:</label>
                        <input type="text" name="ocupacion_p" id="ocupacion_p"
                            class="form-control @error('ocupacion_p') is-invalid @enderror" value="{{ old('ocupacion_p') }}"
                            onchange="acento(this,'ocupacion_p')" oninput="mayusculas(this);">

                        @error('ocupacion_p')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="conocerlo" class="form-label">Tiempo de conocerlo:<span
                                class="red">***</span></label>
                        <input class="form-control @error('conocerlo') is-invalid @enderror" type="number" id="TiemCon"
                            name="conocerlo" placeholder="5" value="{{ old('conocerlo') }}">

                        @error('conocerlo')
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
                <li class="list-group-item list-group-item-danger">PARENTESCO: Cual es la relacion que guardan </li>
                <li class="list-group-item list-group-item-danger">NOMBRE COMPLETO: Nombre completo de tu referencia
                    personal, ejemplo: Jonathan Alejandro Estrada Altamirano </li>
                <li class="list-group-item list-group-item-info">DOMICILIO: Deberá incluir; calle, núm ext., núm int (si
                    fuera el caso), colonia, código postal, muninicipio y entidad </li>
                <li class="list-group-item list-group-item-danger">TELEFONO: Télefono de la referencia personal </li>
                <li class="list-group-item list-group-item-info">OCUPACIÓN: Oficio/Trabajo/Profesión que desempeña la
                    persona</li>
                <li class="list-group-item list-group-item-danger">TIEMPO DE CONOCERLO: Años aproximados de conocer a la
                    persona</li>
            </ul>

        </div>
        <div class="card-footer">

        </div>
    </div>
@endsection
@section('scriptPropios')
    <script src=" {{ asset('/js/texto.js') }}"></script>
@endsection
