@extends('layouts.app')
@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('salud.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Estado de Salud y Hábitos Personales</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="estado_salud" class="form-label">¿Cómo considera su estado de salud actual?<span
                                class="red">***</span></label><br>
                        <select name="estado_salud" id="estado_salud"
                            class="form-select @error('estado_salud') is-invalid @enderror"
                            value="{{ old('estado_salud') }}">
                            <option value="0" {{ old('estado_salud') == '0' ? 'selected' : '' }}>Seleccione</option>
                            <option value="Bueno" {{ old('estado_salud') == 'Bueno' ? 'selected' : '' }}>Bueno</option>
                            <option value="Regular" {{ old('estado_salud') == 'Regular' ? 'selected' : '' }}>Regular
                            </option>
                            <option value="Malo" {{ old('estado_salud') == 'Malo' ? 'selected' : '' }}>Malo</option>
                        </select>
                        @error('estado_salud')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="tipo_de_enfermedad" class="form-label">¿Padece alguna enfermedad crónica?<span
                                class="red">***</span></label><br>
                        <select name="tipo_de_enfermedad" id="tipo_de_enfermedad"
                            class="form-select @error('tipo_de_enfermedad') is-invalid @enderror">
                            <option value="0">Seleccione</option>
                            <option value="Si">Si</option>
                            <option value="No">No</option>
                        </select>
                        @error('tipo_de_enfermedad')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="cual_enfermedad" class="form-label">¿Cuál?</label><br>
                        <input type="text" name="cual_enfermedad" id="cual_enfermedad" class="form-control"
                            onchange="acento(this,'cual_enfermedad')" oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="dep_practica" class="form-label">¿Practica Ud. algún Deporte?<span
                                class="red">***</span></label><br>
                        <select name="dep_practica" id="dep_practica"
                            class="form-select @error('dep_practica') is-invalid @enderror"
                            value="{{ old('dep_practica') }} ">
                            <option value="0" {{ old('dep_practica') == '0' ? 'selected' : '' }}>Seleccione</option>
                            <option value="Si" {{ old('dep_practica') == 'Si' ? 'selected' : '' }}>Si</option>
                            <option value="No" {{ old('dep_practica') == 'No' ? 'selected' : '' }}>No</option>
                        </select>
                        @error('dep_practica')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="club_deportivo" class="form-label">¿Pertenece a algún Club Social o Deportivo?</label>
                        <input type="text" name="club_deportivo" id="club_deportivo"
                            class="form-control @error('club_deportivo') is-invalid @enderror"
                            onchange="acento(this,'club_deportivo')" oninput="mayusculas(this);"
                            value="{{ old('club_deportivo') }}">
                        @error('club_deportivo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4">
                        <label for="pasatiempo" class="form-label">¿Cuál es su pasatiempo favorito?<span
                                class="red">***</span></label>
                        <input type="text" name="pasatiempo" id="pasatiempo"
                            class="form-control @error('pasatiempo') is-invalid @enderror" value="{{ old('pasatiempo') }}"
                            onchange="acento(this,'pasatiempo')" oninput="mayusculas(this);">
                        @error('pasatiempo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-12">
                        <label for="meta_de_vida" class="form-label">¿Cuál es su meta en la vida?<span
                                class="red">***</span></label>
                        <textarea name="meta_de_vida" id="meta_de_vida" rows="3"
                            class="form-control @error('meta_de_vida') is-invalid @enderror" onchange="acento(this,'meta_de_vida')"
                            oninput="mayusculas(this);">{{ old('meta_de_vida') }}</textarea>
                        @error('meta_de_vida')
                            <div class="invalid-feedback">{{ $message }}</div>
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
@endsection

@section('scriptPropios')
    <script src="{{ asset('js/texto.js') }}"></script>
@endsection
