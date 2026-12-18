@extends('layouts.app')
@section('title', 'Lista de Usuarios')

@section('head')
    <!-- CSS solo para este archivo -->
    {{-- <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">
@endsection

@section('contenedor')

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif



    <div class="card">
        <div class="card-header">
            Usuarios
        </div>

        <div class="card-body">



            <form action="{{ route('usuario.guardar') }}" enctype="multipart/form-data" method="POST"
                onkeydown="return event.key !== 'Enter' || event.target.tagName === 'TEXTAREA' || (event.target.tagName === 'INPUT' && event.target.type === 'file');"
                class="mb-2">
                @csrf

                <div class="row">

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" class="form-control" id="name" name="name">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">Nombre de Usuario</label>
                        <input type="text" class="form-control" id="usuario" name="usuario">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">Permisos</label>
                        <select name="permisos" id="permisos" class="form-control">
                            <option value="Todos">
                                Todos
                            </option>
                            <option value="Captura">
                                Captura
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" name="email">
                    </div>

                    <div class="col-lg-2 col-md-4 col-sm-12">
                        <label class="form-label">password</label>
                        <input type="password" class="form-control" id="password" name="password">
                    </div>



                    <div class="col-lg-12 col-md-12 col-sm-12 d-flex flex-wrap justify-content-between mt-3">
                        <button type="submit" class="btn btn-outline-success btn-lg">Guardar</button>
                    </div>

                </div>

            </form>

            <div class="divider"></div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                    <h1><b>Tabla de Usuarios</b></h1>
                </div>

                <table id="DatosEnTabla" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NOMBRE</th>
                            <th>NOMBRE DE USUARIO</th>
                            <th>PERMISO</th>
                            <th>OPCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $registro)
                            <tr>
                                <td>{{ $registro->id }}</td>
                                <td>{{ $registro->name }}</td>
                                <td>{{ $registro->usuario }}</td>
                                <td>{{ $registro->permisos }}</td>
                                <td>

                                    <div class="btn-group-vertical" role="group" aria-label="Basic mixed styles example">
                                        <a href="#" class="btn btn-outline-warning">Editar</a>
                                    </div>
                                    <div class="btn-group-vertical" role="group2" aria-label="Vertical button group2">
                                        <button type="button" class="btn btn-outline-danger">Eliminar</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>NOMBRE</th>
                            <th>NOMBRE DE USUARIO</th>
                            <th>PERMISO</th>
                            <th>OPCIONES</th>
                        </tr>
                    </tfoot>
                </table>



            </div>

        </div>

        <div class="card-footer d-flex flex-wrap justify-content-between">
            <a href="{{ route('escritorio') }}" class="btn btn-outline-danger" id="salirT">Cancelar</a>
        </div>

    </div>
@endsection

@section('scriptPropios')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src=" {{ asset('/js/scripts_Generales/DataTableS.js') }}"></script>
@endsection
