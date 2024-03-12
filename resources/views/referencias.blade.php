@extends('layouts.app')
@section ('contenedor') 
<form action="{{route('referencias.guardar')}}" method="POST" encty>
    @csrf
    <div class="card">
        <div class="card-header">
            <h3>Referencias:</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="parentesco" class="form-label">Parentesco</label><br>
                    <select name="parentesco" id="parentesco" class="form-select" >
                        <option value="padre">Padre</option>
                        <option value="madre">Madre</option>  
                        <option value="esposos">Esposa(o)</option>
                        <option value="hermanos">Hermano(a)</option>
                        <option value="hijos">Hijo(a)</option>
                        <option value="tios">Tío(a)</option>
                        <option value="abuelos">Abuela(o)</option>
                        <option value="sobrinos">Sobrino(a)</option>
                        <option value="bisabuelos">Bisabuelo(a)</option>
                        <option value="otro">Otro</option>                   
                    </select><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="nombre_p" class="form-label">Nombre:</label><br>
                    <input type="text" name="name" id="name" class="form-control" ><br>
                </div> 
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="domicilio_p" class="form-label">Domicilio:</label><br>
                    <input type="text" name="domicilio_p" id="domicilio_p" class="form-control"  ><br>
                </div> 
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="telefono_p" class="form-label">Teléfono:</label><br>
                    <input type="tel" name="telefono_p" id="telefono_p" class="form-control"  ><br>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="ocupacion_p" class="form-label">Ocupacion:</label>
                    <input type="text" name="ocupacion_p" id="ocupacion_p" class="form-control"  ><br>
                </div>
                <div class="col-sm-12 col-md-3 col-lg-3">
                    <label for="conocerlo" class="form-label">Tiempo de conocerlo:</label><br>
                    <select name="conocerlo" id="conocerlo" class="form-select" >
                        <option value="1-11meses">1-11 meses</option>
                        <option value="1 año">1 años</option>  
                        <option value="2 años">2 años</option>
                        <option value="10 años o más">10 años o más</option>
                        <option value="5 años">5 años</option>                
                    </select><br>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
@section('scriptPropios')
<script src="{{asset('js/domicilio.js')}}"></script>
@endsection