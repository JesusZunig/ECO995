@extends('layouts.app')

@section('head')
    <!-- CSS solo para este archivo -->
    <link rel="stylesheet" href="{{ asset('css/obliga.css') }}">
@endsection

@section('contenedor')
    <form action="{{ route('contacto.store') }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-header">
                <h3>Contacto</h3>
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
                        <input type="email" name="email" id="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            placeholder="Ejem: usuario@gmail.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="facebook" class="form-label">Facebook:</label>
                        <input type="text" name="facebook" id="facebook"
                            class="form-control @error('facebook') is-invalid @enderror" value="{{ old('facebook') }}">
                        @error('facebook')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="instagram" class="form-label">Instagram:</label>
                        <input type="text" name="instagram" id="instagram"
                            class="form-control @error('instagram') is-invalid @enderror" value="{{ old('instagram') }}">
                        @error('instagram')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <label for="twitter" class="form-label">X:</label>
                        <input type="text" name="twitter" id="twitter"
                            class="form-control @error('twitter') is-invalid @enderror" value="{{ old('twitter') }}">
                        @error('twitter')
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
                <li class="list-group-item list-group-item-danger">TELEFONO CELULAR: 10 digitos</li>
                <li class="list-group-item list-group-item-info">TELEFONO DE CASA: 10 digitos "SE PUEDE QUEDAR VACIO"</li>
                <li class="list-group-item list-group-item-info">TELEFONO ALTERNO: 10 digitos "SE PUEDE QUEDAR VACIO"</li>
                <li class="list-group-item list-group-item-info">CORREO ELECTRONICO, FACEBOOK, INSTAGRAM, TWITTER: "SE PUEDE
                    QUEDAR VACIO"</li>
            </ul>
        </div>
        <div class="card-footer">
        </div>
    </div>
@endsection
