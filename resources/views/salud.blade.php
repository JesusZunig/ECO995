@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('salud.guardar')}}" method="POST" encty>
    @csrf
    <div class="card">
        <div class="card-header">
            <h3>Estado de Salud y Hábitos Personales</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-4 col-lg-4">
                    <label for="estado_salud" class="form-label">¿Cómo considera su estado de salud actual?</label><br>
                    <select name="estado_salud" id="estado_salud" class="form-select @error('estado_salud') is-invalid @enderror" value="{{old('estado_salud')}}" >
                        <option value="Bueno" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Bueno</option>
                        <option value="Regular" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Regular</option>
                        <option value="Malo" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Malo</option>
                    </select><br>
                    @error('estado_salud')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4">
                    <label for="tipo_de_enfermedad" class="form-label">¿Padece alguna enfermedad crónica?</label><br>
                    <select name="tipo_de_enfermedad" id="tipo_de_enfermedad" class="form-select @error('tipo_de_enfermedad') is-invalid @enderror" value="{{old('tipo_de_enfermedad')}}" >
                        <option value="Si" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Si</option>
                        <option value="No"{{--  {{ $id->tipo_de_sexo == 'Femenino' ? 'selected' : '' }} --}}>No</option>                      
                    </select><br>
                    @error('tipo_de_enfermedad')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4">
                    <label for="cual_enfermedad" class="form-label">¿Cuál?</label><br>
                    <input type="text" name="cual_enfermedad" id="cual_enfermedad" class="form-control"  ><br>

                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-4 col-lg-4">
                    <label for="dep_practica" class="form-label">¿Practica Ud. algún Deporte?</label><br>
                    <select name="dep_practica" id="dep_practica" class="form-select @error('dep_practica') is-invalid @enderror" value="{{old('dep_practica')}} " >
                        <option value="Si" {{-- {{ $id->tipo_de_sexo == 'Masculino' ? 'selected' : '' }} --}}>Si</option>
                        <option value="No"{{--  {{ $id->tipo_de_sexo == 'Femenino' ? 'selected' : '' }} --}}>No</option>                      
                    </select><br>
                    @error('dep_practica')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
                </div>

                <div class="col-sm-12 col-md-4 col-lg-4">
                    <label for="club_deportivo" class="form-label">¿Pertenece a algún Club Social o Deportivo?</label>
                    <input type="text" name="club_deportivo" id="club_deportivo" class="form-control"  ><br>
        
                </div>
                <div class="col-sm-12 col-md-4 col-lg-4">
                    <label for="pasatiempo" class="form-label">¿Cuál es su pasatiempo favorito?</label>
                    <input type="text" name="pasatiempo" id="pasatiempo" class="form-control @error('pasatiempo') is-invalid @enderror" value="{{old('pasatiempo')}}"  ><br>
                    @error('pasatiempo')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
                </div>



            </div>
            <div class="row">
                <div class="col-sm-12 col-md-4 col-lg-4">
                    <label for="meta_de_vida" class="form-label">¿Cuál es su meta en la vida?</label>
                    <textarea name="meta_de_vida" id="meta_de_vida" cols="60" rows="3" class="form-control @error('meta_de_vida') is-invalid @enderror" value="{{old('meta_de_vida')}}"></textarea>
                    @error('meta_de_vida')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
            </div>  
            </div>
        </div>
        <div class="card-footer">
        {{--  <button type="button" id='btn-apellido' class="mb-2 mr-2 btn btn-info">Registar Apellido</button> --}}
            <button type="submit" class="mb-2 mr-2 btn btn-success">Guardar</button>
        </div>
</form>
@endsection
