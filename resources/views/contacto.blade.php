
@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('contacto.guardar')}}" method="POST" encty>
    @csrf
    <div class="card">
        <div class="card-header">
            <h3>Contacto</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="celular" class="form-label">Teléfono Celular:</label>
                    <input type="text" name="celular" id="celular" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="t_casa" class="form-label">Teléfono de Casa:</label>
                    <input type="text" name="t_casa" id="t_casa" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="t_alterno" class="form-label">Teléfono alterno:</label>
                    <input type="text" name="t_alterno" id="t_alterno" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="email" class="form-label">Correo Eléctronico:</label>
                    <input type="email" name="email" id="email" class="form-control"  ><br>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="facebook" class="form-label">Facebook:</label>
                    <input type="text" name="facebook" id="facebook" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="instagram" class="form-label">Instagram:</label>
                    <input type="text" name="instagram" id="instagram" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="twitter" class="form-label">Twitter:</label>
                    <input type="text" name="twitter" id="twitter" class="form-control"  ><br>
                </div>
                
            </div>
            </div>
            <div class="card-footer">
                {{--  <button type="button" id='btn-apellido' class="mb-2 mr-2 btn btn-info">Registar Apellido</button> --}}
                    <button type="submit" class="mb-2 mr-2 btn btn-success">Guardar</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection