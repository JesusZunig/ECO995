@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('Familiares.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Datos Familiares</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="parentesco" class="form-label">Parentesco:<span class="red">***</span></label>
                        <select name="parentesco" id="parentesco"
                            class="form-select @error('parentesco') is-invalid @enderror">
                            <option value="0" @selected(old('parentesco') == '0')>- SELECCIONE -</option>
                            <option value="PADRE" @selected(old('parentesco') == 'PADRE')>PADRE</option>
                            <option value="MADRE" @selected(old('parentesco') == 'MADRE')>MADRE</option>
                            <option value="ESPOSO(O)" @selected(old('parentesco') == 'ESPOSO(O)')>ESPOSO(O)</option>
                            <option value="HERMANO(A)" @selected(old('parentesco') == 'HERMANO(A)')>HERMANO(A)</option>
                            <option value="HIJO(A)<" @selected(old('parentesco') == 'HIJO(A)<')>HIJO(A)</option>
                            <option value="TIO(A)" @selected(old('parentesco') == 'TIO(A)')>TIO(a)</option>
                            <option value="ABUELO(O)" @selected(old('parentesco') == 'ABUELO(O)')>ABUELO(o)</option>
                            <option value="SOBRINO(A)" @selected(old('parentesco') == 'SOBRINO(A)')>SOBRINO(a)</option>
                            <option value="BISABUELO(A)" @selected(old('parentesco') == 'BISABUELO(A)')>BISABUELO(a)</option>
                            <option value="OTRO" @selected(old('parentesco') == 'OTRO')>OTRO</option>
                        </select>
                        @error('parentesco')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="depende" class="form-label">Depende de Usted:</label>
                        <select name="depende" id="depende" class="form-select">
                            <option value="0" @selected(old('parentesco') == '0')>- SELECCIONE -</option>
                            <option value="SI" @selected(old('parentesco') == 'SI')>SI</option>
                            <option value="NO" @selected(old('parentesco') == 'NO')>NO</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="Vive" class="form-label">Estado:</label>
                        <select name="Vive" id="Vive" class="form-select">
                            <option value="0" @selected(old('parentesco') == '0')>- SELECCIONE -</option>
                            <option value="VIVE" @selected(old('parentesco') == 'VIVE')>VIVE</option>
                            <option value="FINADO" @selected(old('parentesco') == 'FINADO')>FINADO</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="sexo" class="form-label">Sexo:</label>
                        <select name="sexo" id="sexo" class="form-select">
                            <option value="0" @selected(old('parentesco') == '0')>- SELECCIONE -</option>
                            <option value="MASCULINO" @selected(old('parentesco') == 'MASCULINO')>MASCULINO</option>
                            <option value="FEMENINO" @selected(old('parentesco') == 'FEMENINO')>FEMENINO</option>
                            <option value="OTRO" @selected(old('parentesco') == 'OTRO')>OTRO</option>
                        </select>
                    </div>
                    <p></p>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="lastname" class="form-label">Nombres:<span class="red">***</span>:</label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                            onchange="acento(this,'name')" oninput="mayusculas(this);">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="apellido_ma" class="form-label">Apellido Paterno:<span class="red">***</span></label>
                        <input type="text" name="apellido_ma" id="apellido_ma"
                            class="form-control @error('apellido_ma') is-invalid @enderror" value="{{ old('apellido_ma') }}"
                            onchange="acento(this,'apellido_ma')" oninput="mayusculas(this);">
                        @error('apellido_ma')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3" id='div-apellido'>
                        <label for="apellido_pa" class="form-label">Apellido Materno:</label>
                        <input type="text" name="apellido_pa" id="apellido_pa" class="form-control"
                            value="{{ old('apellido_pa') }}" onchange="acento(this,'apellido_pa')"
                            oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3" id='div-apellido'>
                        <label for="fecha_nac" class="form-label">Fecha de Nacimiento:</label>
                        <input type="date" name="fecha_nac" id="fecha_nac" class="form-control"
                            value="{{ old('fecha_nac') }}">
                    </div>
                    <p></p>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="ocupacion_familiar" class="form-label">Ocupación:</label>
                        <input name="ocupacion_familiar" id="ocupacion_familiar" class="form-control"
                            value="{{ old('ocupacion_familiar') }}" onchange="acento(this,'ocupacion_familiar')"
                            oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="antecedentes_penales" class="form-label">Antecedentes penales:</label>
                        <input name="antecedentes_penales" id="antecedentes_penales" class="form-control"
                            value="{{ old('antecedentes_penales') }}" onchange="acento(this,'antecedentes_penales')"
                            oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="motivo" class="form-label">Motivo:</label>
                        <input name="motivo" id="motivo" class="form-control" value="{{ old('motivo') }}"
                            onchange="acento(this,'motivo')" oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="anexo" class="form-label">Anexo:</label>
                        <input name="anexo" id="anexo" class="form-control" value="{{ old('anexo') }}"
                            onchange="acento(this,'anexo')" oninput="mayusculas(this);">
                    </div>
                </div>
            </div>
            <div class="card-header">
                <h4>Domicilio Familiar</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <label for="estado" class="form-label">Estado:<span class="red">***</span></label><br>
                        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror" value="{{old('estado')}}" >
                            <option value="0">Seleccione</option>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->estado }}">{{ $estado->estado }}</option>
                            @endforeach
                            <option value="1">Otro Pais</option>
                        </select>
                        @error('estado')
                            <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <label for="municipio" class="form-label">Municipio:<span class="red">***</span></label>
                        <input class="form-control @error('municipio') is-invalid @enderror" type="text" id="municipio"
                            name="municipio" placeholder="Municipio" onchange="acento(this,'municipio')" oninput="mayusculas(this);">
                        @error('municipio')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <label id="municipioPasado" hidden>{{ old('municipio') }}</label>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <label for="local" class="form-label">Localidad:<span class="red">***</span></label>
                        <input class="form-control @error('local') is-invalid @enderror" type="text" id="local"
                            name="local" placeholder="Localidad" onchange="acento(this,'local')" oninput="mayusculas(this);">
                        @error('local')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <label id="localPasado" hidden>{{ old('local') }}</label>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <label for="colonia" class="form-label">Colonia:</label>
                        <input class="form-control @error('colonia') is-invalid @enderror" type="text" id="colonia"
                            name="colonia" placeholder="Colonia" onchange="acento(this,'colonia')" oninput="mayusculas(this);">
                        <label id="coloniaPasado" hidden>{{ old('colonia') }}</label>
                        @error('colonia')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="calle" class="form-label">Calle:</label>
                        <input type="text" name="calle" id="calle" class="form-control"
                            value="{{ old('calle') }}" onchange="acento(this,'calle')" oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="n_interior" class="form-label">Número Interior # :</label>
                        <input type="number" name="n_interior" id="n_interior" class="form-control"
                            value="{{ old('n_interior') }}">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="n_exterior" class="form-label">Número Exterior # :</label>
                        <input type="number" name="n_exterior" id="n_exterior" class="form-control"
                            value="{{ old('n_exterior') }}">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="calle_1" class="form-label">Entre Calle 1:</label>
                        <input type="text" name="calle_1" id="calle_1" class="form-control"
                            value="{{ old('calle_1') }}" onchange="acento(this,'calle_1')" oninput="mayusculas(this);">
                    </div>
                    <p></p>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="calle_2" class="form-label">Entre Calle 2:</label>
                        <input type="text" name="calle_2" id="calle_2" class="form-control"
                            value="{{ old('calle_2') }}" onchange="acento(this,'calle_2')" oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="referencias" class="form-label">Referencias:</label>
                        <input type="text" name="referencias" id="referencias" class="form-control"
                            value="{{ old('referencias') }}" onchange="acento(this,'referencias')"
                            oninput="mayusculas(this);">
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="coordenadas_x" class="form-label">Longitud (Coordenas X):</label>
                        <input type="text" name="coordenadas_x" id="coordenadas_x" class="form-control"
                            value="{{ old('coordenadas_x') }}">
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="coordenadas_y" class="form-label">Longitud (Coordenas Y):</label>
                        <input type="text" name="coordenadas_y" id="coordenadas_y" class="form-control"
                            value="{{ old('coordenadas_y') }}">
                    </div>
                    <div class="col-sm-12 col-md-2 col-lg-2">
                        <label for="codigo_postal" class="form-label">Código Postal:</label>
                        <input type="number" name="codigo_postal" id="codigo_postal" class="form-control"
                            value="{{ old('codigo_postal') }}">
                    </div>
                </div>
            </div>
            <div class="card-header">
                <h4>Contacto Familiar</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="celular" class="form-label">Teléfono Celular:<span class="red">***</span></label>
                        <input type="number" name="celular" id="celular"
                            class="form-control @error('celular') is-invalid @enderror" value="{{ old('celular') }}"
                            placeholder="Ejem: 3197253745">
                        @error('celular')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="t_casa" class="form-label">Teléfono de Casa:</label>
                        <input type="number" name="t_casa" id="t_casa"
                            class="form-control @error('t_casa') is-invalid @enderror" value="{{ old('t_casa') }}"
                            placeholder="Ejem: 3197253745">
                        @error('t_casa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="t_alterno" class="form-label">Teléfono Alterno:</label>
                        <input type="number" name="t_alterno" id="t_alterno"
                            class="form-control @error('t_alterno') is-invalid @enderror" value="{{ old('t_alterno') }}"
                            placeholder="Ejem: 3197253745">
                        @error('t_alterno')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="email" class="form-label">Correo Eléctronico:</label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email') }}" placeholder="Ejem: usuario@gmail.com">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="facebook" class="form-label">Facebook:</label>
                        <input type="text" name="facebook" id="facebook" class="form-control"
                            value="{{ old('facebook') }}">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="instagram" class="form-label">Instagram:</label>
                        <input type="text" name="instagram" id="instagram" class="form-control"
                            value="{{ old('instagram') }}">
                    </div>
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="twitter" class="form-label">Twitter:</label>
                        <input type="text" name="twitter" id="twitter" class="form-control"
                            value="{{ old('twitter') }}">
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
    <script src="{{ asset('js/domicilio.js') }}"></script>
    <script src="{{ asset('js/scripts_Generales/texto.js') }}"></script>
@endsection
