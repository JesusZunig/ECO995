@extends('layouts.app')
@section('title', 'Control Alumnos')

@section('head')
    <!-- CSS solo para este archivo -->
    {{-- <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">
@endsection

@section('contenedor')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('act'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('act') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Registro de alumnos
        </div>

        <div class="card-body">



            <form action="{{ route('alumno.guardar', $id) }}" enctype="multipart/form-data" method="POST"
                onkeydown="return event.key !== 'Enter' || event.target.tagName === 'TEXTAREA' || (event.target.tagName === 'INPUT' && event.target.type === 'file');"
                class="mb-2">
                @csrf

                <div class="row">


                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <label class="form-label">Nombre del Alumno</label>
                        <input type="text" class="form-control @error('Nombre_Alumno') is-invalid @enderror"
                            id="Nombre_Alumno" name="Nombre_Alumno"
                            value="{{ old('Nombre_Alumno', $alumno->Nombre_Alumno) }}">

                        @error('Nombre_Alumno')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <label class="form-label">Teléfono</label>
                        <input type="text" class="form-control @error('Telefono') is-invalid @enderror" id="Telefono"
                            name="Telefono" value="{{ old('Telefono', $alumno->Telefono) }}">

                        @error('Telefono')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <label class="form-label">Correo</label>
                        <input type="text" class="form-control @error('Correo') is-invalid @enderror" id="Correo"
                            name="Correo" value="{{ old('Correo', $alumno->Correo) }}">

                        @error('Correo')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <label class="form-label">Nivel</label>
                        <select name="Nivel" id="Nivel" class="form-control @error('Nivel') is-invalid @enderror">
                            <option value="">Seleccionar</option>
                            <option value="Básico" {{ old('Nivel', $alumno->Nivel) == 'Básico' ? 'selected' : '' }}>Básico
                            </option>
                            <option value="Intermedio"
                                {{ old('Nivel', $alumno->Nivel) == 'Intermedio' ? 'selected' : '' }}>Intermedio
                            </option>
                            <option value="Avanzado" {{ old('Nivel', $alumno->Nivel) == 'Avanzado' ? 'selected' : '' }}>
                                Avanzado
                            </option>
                        </select>

                        @error('Nivel')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-12">
                        <label class="form-label">Fecha de Inscripción</label>
                        <input type="date" class="form-control @error('Fecha_Inscripcion') is-invalid @enderror"
                            id="Fecha_Inscripcion" name="Fecha_Inscripcion"
                            value="{{ old('Fecha_Inscripcion', $alumno->Fecha_Inscripcion) }}">

                        @error('Fecha_Inscripcion')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-lg-12 col-md-12 col-sm-12 d-flex flex-wrap justify-content-between mt-3">
                        <button type="button" class="btn btn-outline-info btn-lg" id="limpiar">Limpiar</button>
                        @if ($id == 0)
                            <button type="submit" class="btn btn-outline-success btn-lg">Guardar</button>
                        @else
                            <button type="submit" class="btn btn-outline-warning btn-lg">Actualizar</button>
                        @endif

                    </div>

                </div>

            </form>

            <div class="divider"></div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 text-center">
                    <h1><b>Tabla de Alumnos</b></h1>
                </div>

                <table id="DatosEnTabla" class="display nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NOMBRE</th>
                            <th>TELEFONO</th>
                            <th>CORREO</th>
                            <th>NIVEL</th>
                            <th>FECHA DE INSCRIPCIÓN</th>
                            <th>OPCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alumnos as $registro)
                            <tr>
                                <td>{{ $registro->id }}</td>
                                <td>{{ $registro->Nombre_Alumno }}</td>
                                <td>{{ $registro->Telefono }}</td>
                                <td>{{ $registro->Correo }}</td>
                                <td>{{ $registro->Nivel }}</td>
                                <td>{{ $registro->Fecha_Inscripcion }}</td>
                                <td>

                                    <div class="btn-group-vertical" role="group" aria-label="Basic mixed styles example">
                                        <a href="{{ route('alumno.vista', $registro->id) }}"
                                            class="btn btn-outline-warning">Editar</a>
                                    </div>
                                    <div class="btn-group-vertical" role="group2" aria-label="Vertical button group2">
                                        <form id="SoftDelete" class="eliminarform"
                                            action="{{ route('alumno.delete', $registro->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">Eliminar</button>
                                        </form>
                                    </div>
                                    <div class="btn-group-vertical" role="group" aria-label="Basic mixed styles example">
                                        <a href="{{ route('pago.vista', $registro->id) }}"
                                            class="btn btn-outline-info">Pago</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>NOMBRE</th>
                            <th>TELEFONO</th>
                            <th>CORREO</th>
                            <th>NIVEL</th>
                            <th>FECHA DE INSCRIPCIÓN</th>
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
    <script src=" {{ asset('/js/scripts_Generales/Limpiar.js') }}"></script>
@endsection
