@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('Habilidades.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Habilidades</h3>
            </div>
            <div class="card-body">
                <div class="row">

                    <div class="col-sm-12 col-md-12 col-lg-6">
                        <label for="funcion_que_domina" class="form-label">Que funciones de oficina domina:</label>
                        <textarea name="funcion_que_domina" id="funcion_que_domina" cols="30" rows="3"
                            class="form-control @error('funcion_que_domina') is-invalid @enderror" onchange="acento(this,'funcion_que_domina')"
                            oninput="mayusculas(this);"
                            placeholder="Gestión de documentos, gestión de datos, atención telefónica, redacción de informes y otros documentos"></textarea>

                        @error('funcion_que_domina')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-sm-12 col-md-12 col-lg-6">
                        <label for="equipo_que_maneja" class="form-label">Máquinas de oficina o taller que sepa
                            manejar:</label>
                        <textarea name="equipo_que_maneja" id="equipo_que_maneja" cols="30" rows="3"
                            class="form-control @error('equipo_que_maneja') is-invalid @enderror" onchange="acento(this,'equipo_que_maneja')"
                            oninput="mayusculas(this);" placeholder="Equipos de proyección, computadora, impresoras, fotocopiadoras"></textarea>
                        @error('equipo_que_maneja')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-sm-12 col-md-12 col-lg-6">
                        <label for="software_que_maneja" class="form-label">Software que conoce:</label>
                        <textarea name="software_que_maneja" id="software_que_maneja" cols="30" rows="3"
                            class="form-control @error('software_que_maneja') is-invalid @enderror"
                            onchange="acento(this,'software_que_maneja')" oninput="mayusculas(this);"
                            placeholder="Microsoft Office (Word, Excel, PowerPoint), suites de Google (Google Docs, Google Sheets), Visual Studio."></textarea>
                        @error('software_que_maneja')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-sm-12 col-md-12 col-lg-6">
                        <label for="Habilidad_que_maneja" class="form-label">Otros trabajos o funciones que domina:<span
                                class="red">***</span></label>
                        <textarea name="Habilidad_que_maneja" id="Habilidad_que_maneja" cols="30" rows="5"
                            class="form-control @error('Habilidad_que_maneja') is-invalid @enderror"
                            onchange="acento(this,'Habilidad_que_maneja')" oninput="mayusculas(this);"
                            placeholder="Manejo maquinaria pesada como la excavadora. Sé manejar el cautín, estaciones de calor y otras herramientas para soldar. Tengo conocimientos en como conducir tráiler's. Sé cosas de albañilería además de conocimientos de como reparar electrodomésticos como lavadoras, refrigeradores, etc."></textarea>
                        @error('Habilidad_que_maneja')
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
                <li class="list-group-item list-group-item-info">FUNCIONES DE OFICINA: Relacionado a la atencion al
                    cliente, gestión de informacion, etc.</li>
                <li class="list-group-item list-group-item-info">MÁQUINAS DE OFICINA QUE MANEJA: Se refiere al manejo de
                    equipo que se encontraria normalmente en la oficina (computadoras, impresoras, etc) </li>
                <li class="list-group-item list-group-item-info">SOFTWARE QUE MAJENA: Son todos los programas que domina
                    como la paqueteria de office, programas de diseño, programación, etc. </li>
                <li class="list-group-item list-group-item-danger">OTROS TRABAJOS O FUNCIONES: Son todas aquellas
                    habilidades que no entran en ninguna de las anteriores o manejo de equipo que no sean de oficina</li>
            </ul>

        </div>
        <div class="card-footer">

        </div>
    </div>
@endsection
@section('scriptPropios')
    <script src=" {{ asset('/js/texto.js') }}"></script>
@endsection
