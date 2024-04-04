@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('idiomas.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Idiomas</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="estado_idioma_maneja" class="form-label">Maneja algun otro idioma:<span
                                class="red">***</span></label>
                        <select name="estado_idioma_maneja" id="estado_idioma_maneja"
                            class="form-select  @error('estado_idioma_maneja') is-invalid @enderror">
                            <option value="0" @selected(old('estado_idioma_maneja') == '0')>- SELECCIONE -</option>
                            <option value="SI" @selected(old('estado_idioma_maneja') == 'SI')>SI</option>
                            <option value="NO" @selected(old('estado_idioma_maneja') == 'NO')>NO</option>
                        </select>
                        @error('estado_idioma_maneja')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="estado_idioma" class="form-label">¿Cual?:</label>
                        <select name="estado_idioma" id="estado_idioma" class="form-select">
                            <option value="0" @selected(old('estado_idioma') == '0')>- SELECCIONE -</option>
                            <option value="INGLES" @selected(old('estado_idioma') == 'INGLES')>INGLES</option>
                            <option value="ALEMAN" @selected(old('estado_idioma') == 'ALEMAN')>ALEMAN</option>
                            <option value="CHINO" @selected(old('estado_idioma') == 'CHINO')>CHINO</option>
                            <option value="FRANCES" @selected(old('estado_idioma') == 'FRANCES')>FRANCES</option>
                            <option value="ITALIANO" @selected(old('estado_idioma') == 'ITALIANO')>ITALIANO</option>
                            <option value="PORTUGUES" @selected(old('estado_idioma') == 'PORTUGUES')>PORTUGUES</option>
                            <option value="1" @selected(old('estado_idioma') == '1')>OTRO</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="nivel_idioma_h" class="form-label">Nivel Hablado (%):</label>
                        <input type="number" name="nivel_idioma_h" id="nivel_idioma_h" class="form-control"
                            value="{{ old('nivel_idioma_h') }}" placeholder="Ejem: 90">
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="nivel_idioma_e" class="form-label">Nivel Escrito (%):</label>
                        <input type="number" name="nivel_idioma_e" id="nivel_idioma_e" class="form-control"
                            value="{{ old('nivel_idioma_e') }}" placeholder="Ejem: 50">
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="nivel_idioma_l" class="form-label">Nivel Leido (%):</label>
                        <input type="number" name="nivel_idioma_l" id="nivel_idioma_l" class="form-control"
                            value="{{ old('nivel_idioma_l') }}" placeholder="Ejem: 80">
                    </div>
                </div>
                <p></p>
                <div class="row">
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="certificacion" class="form-label">¿Cuantas con alguna cetificación??</label>
                        <select name="certificacion" id="certificacion" class="form-select">
                            <option value="0" @selected(old('certificacion') == '0')>- SELECCIONE -</option>
                            <option value="SI" @selected(old('certificacion') == 'SI')>SI</option>
                            <option value="NO" @selected(old('certificacion') == 'NO')>NO</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="certificacion_tipo" class="form-label">¿Cuál?</label>
                        <input type="text" name="certificacion_tipo" id="certificacion_tipo" class="form-control"
                            value="{{ old('certificacion_tipo') }}" placeholder="Ejem: TOEFL, Cambridge, CENNI..."
                            onchange="acento(this,'documento_recibido')" oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="fecha_certificacion" class="form-label">Día, Mes y Año de Certificación</label>
                        <input type="date" name="fecha_certificacion" id="fecha_certificacion" class="form-control"
                            value="{{ old('fecha_certificacion') }}">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="anos_certificacion" class="form-label">Años que dura la Certificación:</label>
                        <select name="anos_certificacion" id="anos_certificacion" class="form-select">
                            <option value="0" @selected(old('anos_certificacion') == '0')>- SELECCIONE -</option>
                            <option value="2 AÑOS" @selected(old('anos_certificacion') == '2 AÑOS')>2 AÑOS</option>
                            <option value="5 AÑOS" @selected(old('anos_certificacion') == '5 AÑOS')>5 AÑOS</option>
                            <option value="10 AÑOS O MAS" @selected(old('anos_certificacion') == '10 AÑOS O MAS')>10 AÑOS O MAS</option>
                            <option value="1" @selected(old('anos_certificacion') == '1')>OTRO</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex bd-highlight">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <button type="submit" class="mb-2 mr-2 btn btn-success"name="boton" value="1">Almacenar Y Continuar</button>

                    <button type="submit" class="mb-2 mr-2 btn btn-info" name="boton" value="2">Almacenar Y Agregar Otro Idioma</button>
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
                <li class="list-group-item list-group-item-success">Almacenar Y Continuar: Para guardar la informacion y pasar a la siguiente seccion</li>
                <li class="list-group-item list-group-item-info">Almacenar Y Agregar Otro Idioma: Para guardar la informacion y agregar otro idioma</li>
            </ul>
        </div>
        <div class="card-footer">
        </div>
    </div>
@endsection

@section('scriptPropios')
    <script src="{{ asset('js/scripts_Generales/texto.js') }}"></script>
@endsection
