@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('DomicilioFiscal.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Domicilio Fiscal Actual </h3> <button value="{{ $domFiscal->id }}" id="info"
                    class="ms-3 pt-0 pb-0 mt-2 mb-2 mr-2 btn-transition btn btn-outline-info">Domicilio Fiscal si es el
                    mismo
                    que el domicilio personal</button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <label for="Entidad_de_nacimiento" class="form-label">Estado:<span
                                class="red">***</span></label><br>
                        <select name="estado" id="estado" class="form-select @error('estado') is-invalid @enderror">
                            <option value="0">Seleccione</option>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->estado }}">{{ $estado->estado }}</option>
                            @endforeach
                            <option value="1">Otro Pais</option>
                        </select>
                        @error('estado')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <input id="estadoPasado" value="{{ old('estado') }}" hidden>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <label for="municipio" class="form-label">Municipio:<span class="red">***</span></label>
                        <input class="form-control @error('municipio') is-invalid @enderror" type="text" id="municipio"
                            name="municipio" placeholder="Municipio" onchange="acento(this,'municipio')"
                            oninput="mayusculas(this);">
                        @error('municipio')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <input id="municipioPasado" value="{{ old('municipio') }}" hidden>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <label for="local" class="form-label">Localidad:<span class="red">***</span></label>
                        <input class="form-control @error('local') is-invalid @enderror" type="text" id="local"
                            name="local" placeholder="Localidad" onchange="acento(this,'local')"
                            oninput="mayusculas(this);">
                        @error('local')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <input id="localPasado" value="{{ old('local') }}" hidden>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-3">
                        <label for="colonia" class="form-label">Colonia:</label>
                        <input class="form-control @error('colonia') is-invalid @enderror" type="text" id="colonia"
                            name="colonia" placeholder="Colonia" onchange="acento(this,'colonia')"
                            oninput="mayusculas(this);">

                        @error('colonia')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                        <input id="coloniaPasado" value="{{ old('colonia') }}" hidden>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <label for="calle" class="form-label">Calle:<span class="red">***</span></label>
                        <input type="text" name="calle" id="calle"
                            class="form-control @error('calle') is-invalid @enderror" value="{{ old('calle') }}"
                            placeholder="Nombre de la Calle Donde Vive" onchange="acento(this,'calle')"
                            oninput="mayusculas(this);">
                        @error('calle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <label for="n_exterior" class="form-label">Núm. Exterior:<span class="red">***</span></label>
                        <input type="text" name="n_exterior" id="n_exterior" class="form-control"
                            class="form-control @error('n_exterior') is-invalid @enderror" value="{{ old('n_exterior') }}"
                            placeholder="0000">
                        @error('n_exterior')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-2">
                        <label for="n_interior" class="form-label">Núm. Interior:</label>
                        <input type="text" name="n_interior" id="n_interior" class="form-control"
                            class="form-control @error('n_interior') is-invalid @enderror" value="{{ old('n_interior') }}"
                            placeholder="A, 1, etc." onchange="acento(this,'n_interior')" oninput="mayusculas(this);">
                        @error('n_interior')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <label for="calle_1" class="form-label">Entre Calle 1:<span class="red">***</span></label>
                        <input type="text" name="calle_1" id="calle_1" class="form-control"
                            class="form-control @error('calle_1') is-invalid @enderror" value="{{ old('calle_1') }}"
                            placeholder="Nombre de la Calle 1" onchange="acento(this,'colocalle_1nia')"
                            oninput="mayusculas(this);">
                        @error('calle_1')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <label for="calle_2" class="form-label">Entre Calle 2:</label>
                        <input type="text" name="calle_2" id="calle_2" class="form-control"
                            class="form-control @error('calle_2') is-invalid @enderror" value="{{ old('calle_2') }}"
                            placeholder="Nombre de la calle 2" onchange="acento(this,'calle_2')"
                            oninput="mayusculas(this);">
                        @error('calle_2')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-8">
                        <label for="referencias_c" class="form-label">Referencias:<span class="red">***</span></label>
                        <input type="text" name="referencias_c" id="referencias_c"
                            class="form-control @error('referencias_c') is-invalid @enderror"
                            value="{{ old('referencias_c') }}"
                            placeholder="referencias para localizar el domicilio, ejemplo:  a un costado de -frente a, etc."
                            onchange="acento(this,'referencias_c')" oninput="mayusculas(this);">
                        @error('referencias_c')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <label for="coordenadas_x" class="form-label">Coordenada X:<span
                                class="red">***</span></label>
                        <input type="text" name="coordenadas_x" id="coordenadas_x"
                            class="form-control @error('coordenadas_x') is-invalid @enderror"
                            value="{{ old('coordenadas_x') }}" placeholder="Ejemplo: 21.123456">
                        @error('coordenadas_x')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <label for="coordenadas_y" class="form-label">Coordenada Y:<span
                                class="red">***</span></label>
                        <input type="text" name="coordenadas_y" id="coordenadas_y"
                            class="form-control @error('coordenadas_y') is-invalid @enderror"
                            value="{{ old('coordenadas_y') }}" placeholder="Ejemplo -104.123456">
                        @error('coordenadas_y')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <label for="codigo_postal" class="form-label">Código Postal:<span
                                class="red">***</span></label>
                        <input type="text" name="codigo_postal" id="codigo_postal"
                            class="form-control @error('codigo_postal') is-invalid @enderror"
                            value="{{ old('codigo_postal') }}" placeholder="Ejemplo: 63000">
                        @error('codigo_postal')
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
    <br>
    <div class="card">
        <div class="card-header">
            <h3>Informacion de Llenado <span class="red">***</span></h3>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item list-group-item-danger">ESTADO: Estado en el que vive</li>
                <li class="list-group-item list-group-item-danger">MUNICIPIO: Municipio en el que vive</li>
                <li class="list-group-item list-group-item-danger">LOCALIDAD: Localidad en el que vive, en caso de vivir en
                    cabecera municipal
                    en LOCALIDAD seleccionar o escribir el nombre del municipio; sino esta la LOCALIDAD EN LA LISTA
                    seleccionar la ULTIMA OPCION DE LA LISTA = "OTRA/NoAplica".</li>
                <li class="list-group-item list-group-item-danger">COLONIA: Colonia en el que vive, en caso de no
                    encontrarse en la lista seleccionar la ULTIMA OPCION DE LA LISTA = "OTRA/NoAplica".</li>
                <li class="list-group-item list-group-item-danger">CALLE: Calle/Av./Boulevard,Etc. Por la que Vive, sino
                    existe Agregar "Calle sin Nombre O No existe Calle"</li>
                <li class="list-group-item list-group-item-danger">NUM. EXTERIOR: Numero Exterior del domicilio, sino tiene
                    numero agregar "00"</li>
                <li class="list-group-item list-group-item-info">NUM. INTERIOR: Numero Interior del Domicilio en caso de no
                    aplicar "SE PUEDE QUEDAR VACIO"</li>
                <li class="list-group-item list-group-item-danger">ENTRE CALLE 1: En caso de aplicar entre calles Agregar
                    la Primera calle -- en caso de ser esquina agrgar con que esquina aplica</li>
                <li class="list-group-item list-group-item-info">ENTRE CALLE 2: Si el Domicilio esta entre 2 calles agregar
                    el nombre de la segunda calle SINO APLICA deja Vacio</li>
                <li class="list-group-item list-group-item-danger">REFERENCIAS: referencias para localizar el domicilio,
                    ejemplo: junto a una tienda de nombre, frente a un parque, domicilio en color, etc.</li>
                <li class="list-group-item list-group-item-danger">COORDENADA X: se puede obtener de google maps ejemplo:
                    21.123456 </li>
                <li class="list-group-item list-group-item-danger">COORDENADA Y: se puede obtener de google maps ejemplo:
                    -104.123456 </li>
            </ul>

        </div>
        <div class="card-footer">

        </div>
    </div>
@endsection

@section('scriptPropios')
    <script src="{{ asset('js/domicilio.js') }}"></script>
    <script src="{{ asset('js/domicilioFiscal.js') }}"></script>
    <script src="{{ asset('js/recuperardomicilio.js') }}"></script>
    <script src="{{ asset('js/scripts_Generales/select2.js') }}"></script>
    <script src="{{ asset('js/texto.js') }}"></script>
@endsection
