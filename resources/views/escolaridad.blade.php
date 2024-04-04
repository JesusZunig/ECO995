@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('escolaridad.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Escolaridad</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="nivel_de_estudio" class="form-label">Nivel de Estudios:<span
                                class="red">***</span></label>
                        <select name="nivel_de_estudio" id="nivel_de_estudio"
                            class="form-select @error('nivel_de_estudio') is-invalid @enderror">
                            <option value="0" @selected(old('nivel_de_estudio') == '0')>- SELECCIONE -</option>
                            <option value="SIN INFORMACION" @selected(old('nivel_de_estudio') == 'SIN INFORMACION')>SIN INFORMACION</option>
                            <option value="PREESCOLAR" @selected(old('nivel_de_estudio') == 'PREESCOLAR')>PREESCOLAR</option>
                            <option value="PRIMARIA" @selected(old('nivel_de_estudio') == 'PRIMARIA')>PRIMARIA</option>
                            <option value="SECUNDARIA" @selected(old('nivel_de_estudio') == 'SECUNDARIA')>SECUNDARIA</option>
                            <option value="TECNOLOGO" @selected(old('nivel_de_estudio') == 'TECNOLOGO')>TECNOLOGO</option>
                            <option value="BACHILLERATO GENERAL" @selected(old('nivel_de_estudio') == 'BACHILLERATO GENERAL')>BACHILLERATO GENERAL</option>
                            <option value="BACHILLERATO TECNOLOGICO" @selected(old('nivel_de_estudio') == 'BACHILLERATO TECNOLOGICO')>BACHILLERATO TECNOLOGICO
                            </option>
                            <option value="PROFESIONAL TECNICO" @selected(old('nivel_de_estudio') == 'PROFESIONAL TECNICO')>PROFESIONAL TECNICO</option>
                            <option value="TECNICO SUPERIOR UNIVERSITARIO"@selected(old('nivel_de_estudio') == 'TECNICO SUPERIOR UNIVERSITARIO')>TECNICO SUPERIOR
                                UNIVERSITARIO</option>
                            <option value="LICENCIATURA"@selected(old('nivel_de_estudio') == 'LICENCIATURA')>LICENCIATURA</option>
                            <option value="ESPECIALIZACION"@selected(old('nivel_de_estudio') == 'ESPECIALIZACION')>ESPECIALIZACION</option>
                            <option value="MAESTRIA"@selected(old('nivel_de_estudio') == 'MAESTRIA')>MAESTRIA</option>
                            <option value="DOCTORADO"@selected(old('nivel_de_estudio') == 'DOCTORADO')>DOCTORADO</option>
                            <option value="1"@selected(old('nivel_de_estudio') == '1')>OTRO</option>
                        </select>
                        @error('nivel_de_estudio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="proceso" class="form-label">Proceso:<span class="red">***</span></label>
                        <select name="proceso" id="proceso" class="form-select @error('proceso') is-invalid @enderror">
                            <option value="0" @selected(old('proceso') == '0')>- SELECCIONE -</option>
                            <option value="CONCLUIDO" @selected(old('proceso') == 'CONCLUIDO')>CONCLUIDO</option>
                            <option value="NO CONCLUIDO" @selected(old('proceso') == 'NO CONCLUIDO')>NO CONCLUIDO</option>
                            <option value="EN PROCESO" @selected(old('proceso') == 'EN PROCESO')>EN PROCESO</option>
                        </select>
                        @error('proceso')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="nombre_escuela" class="form-label">Nombre de la Escuela:</label>
                        <input type="text" name="nombre_escuela" id="nombre_escuela" class="form-control"
                            placeholder="Ejem: ESC SEC BENITO JUAREZ" value="{{ old('nombre_escuela') }}"
                            onchange="acento(this,'nombre_escuela')" oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="direccion_escuela" class="form-label">Dirección de la Escuela:</label>
                        <input type="text" name="direccion_escuela" id="direccion_escuela" class="form-control"
                            placeholder="COLONIA, CALLE, NUMERO" value="{{ old('direccion_escuela') }}"
                            onchange="acento(this,'direccion_escuela')" oninput="mayusculas(this);">
                    </div>
                    <P></P>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="fecha_inicio_escuela" class="form-label">Fecha de Inicio:</label>
                        <input type="date" name="fecha_inicio_escuela" id="fecha_inicio_escuela" class="form-control"
                            value="{{ old('fecha_inicio_escuela') }}">
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2" id="fecha_terminacion">
                        <label for="fecha_terminacion" class="form-label">Fecha de Termino:</label>
                        <input type="date" name="fecha_terminacion" id="fecha_terminacion" class="form-control"
                            value="{{ old('fecha_terminacion') }}">
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="titulo" class="form-label">Titulo:</label>
                        <input type="text" name="titulo" id="titulo" class="form-control"
                            placeholder="Ejem: LIC EN DERECHO, ING CIVIL..." value="{{ old('titulo') }}"
                            onchange="acento(this,'titulo')" oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="documento_recibido" class="form-label">Documento Recibido:</label>
                        <input type="text" name="documento_recibido" id="documento_recibido" class="form-control"
                            placeholder="Ejem: TITULO, CONSTANCIA, DIPLOMA..." value="{{ old('documento_recibido') }}"
                            onchange="acento(this,'documento_recibido')" oninput="mayusculas(this);">
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex bd-highlight">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <button type="submit" class="mb-2 mr-2 btn btn-success"name="boton" value="1">Almacenar Y
                        Continuar</button>

                    <button type="submit" class="mb-2 mr-2 btn btn-info" name="boton" value="2">Almacenar Y
                        Agregar Otra Escolaridad</button>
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
                <li class="list-group-item list-group-item-danger">NIVEL DE ESTUDIOS: Ultimo nivel de estudio que curso
                </li>
                <li class="list-group-item list-group-item-danger">PROCESO: Momento en el que se encuentra de su ultimo
                    nivel de estudio</li>
                <p></p>
                <li class="list-group-item list-group-item-success">Almacenar Y Continuar: Para guardar la informacion y
                    pasar a la siguiente seccion</li>
                <li class="list-group-item list-group-item-info">Almacenar Y Agregar Otra Escolaridad: Para guardar la
                    informacion y agregar otra escolaridad</li>
            </ul>
        </div>
        <div class="card-footer">
        </div>
    </div>
@endsection
@section('scriptPropios')
    <script src="{{ asset('js/escolaridad.js') }}"></script>
    <script src="{{ asset('js/scripts_Generales/texto.js') }}"></script>
@endsection
