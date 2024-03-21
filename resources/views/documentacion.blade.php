@extends('layouts.app')
@section ('contenedor') 
    <form action="{{route('documentaciona.guardar')}}" method="POST">
        @csrf    
        <div class="card">
            <div class="card-header">
                <h3>Documentación</h3>
            </div>
            <div class="card-body">
               
                    <div class="row">
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="folio_ine" class="form-label">Folio INE (CIC):</label><br>
                            <input type="text" name="folio_ine" id="folio_ine" class="form-control  @error('folio_ine') is-invalid @enderror" value="{{old('folio_ine')}}" ><br>
                            @error('folio_ine')
                                <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>  
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="afore" class="form-label">AFORE:</label><br>
                            <input type="text" name="afore" id="afore" class="form-control  @error('afore') is-invalid @enderror" value="{{old('afore')}}" ><br>
                            @error('afore')
                                <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>  
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="curp" class="form-label">CURP:</label><br>
                            <input type="text" name="curp" id="curp" class="form-control @error('curp') is-invalid @enderror" value="{{old('curp')}}" ><br>
                            @error('curp')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>  
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="rfc_sin_homoclave" class="form-label">RFC (Sin homoclave):</label><br>
                            <input type="text" name="rfc_sin_homoclave" id="rfc_sin_homoclave" class="form-control @error('rfc_sin_homoclave') is-invalid @enderror" value="{{old('rfc_sin_homoclave')}}" ><br>
                            @error('rfc_sin_homoclave')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>  
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="homoclave_rfc" class="form-label">Homoclave del RFC:</label><br>
                            <input type="text" name="homoclave_rfc" id="homoclave_rfc" class="form-control @error('homoclave_rfc') is-invalid @enderror" value="{{old('homoclave_rfc')}}" ><br>
                            @error('homoclave_rfc')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>  
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="seguro_social" class="form-label">Número de Seguridad Social:</label><br>
                            <input type="text" name="seguro_social" id="seguro_social" class="form-control  @error('seguro_social') is-invalid @enderror" value="{{old('seguro_social')}}" ><br>
                            @error('seguro_social')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>  
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="cartilla_militar" class="form-label">Cartilla Servicio Militar No.:</label><br>
                            <input type="text" name="cartilla_militar" id="cartilla_militar" class="form-control  @error('cartilla_militar') is-invalid @enderror" value="{{old('cartilla_militar')}}" ><br>
                            @error('cartilla_militar')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>  
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="no_pasaporte" class="form-label">Pasaporte No.:</label><br>
                            <input type="text" name="rfc_sin_homoclave" id="rfc_sin_homoclave" class="form-control  @error('no_pasaporte') is-invalid @enderror" value="{{old('no_pasaporte')}}" ><br>
                            @error('no_pasaporte')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>  
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="tiene_licencia" class="form-label">¿Tiene Licencia de Manejo?</label><br>
                            <select name="tiene_licencia" id="tiene_licencia" class="form-select" >
                                <option value="Si">Si</option>
                                <option value="No">No</option>                      
                            </select><br>
                        </div>
                        <div class="col-sm-12 col-md-3 col-lg-3">
                            <label for="tipo_licencia" class="form-label">Tipo de Licencia que tiene:</label><br>
                            <select name="tipo_licencia" id="tipo_licencia" class="form-select @error('tipo_licencia') is-invalid @enderror" value="{{old('tipo_licencia')}}" >
                                <option value="Chofer en general">A) Chofer en general</option>
                                <option value="Vehiculos particulares">B) Vehículos particulares,livianos y sin actividad comercial</option> 
                                <option value="Motociclita">C) Motociclistas</option> 
                                <option value="Otro">D) Otro</option>                    
                            </select><br>
                            @error('tipo_licencia')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-6 col-lg-6">
                            <label for="extranjero_documento" class="form-label">Si es extranjero que documento le permite trabajar en México:</label><br>
                            <input type="text" name="extranjero_documento" id="extranjero_documento" class="form-control" ><br>
                        </div> 
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-4 col-lg-4">
                            <label for="img_ine" class="form-label">Foto INE:</label><br>
                            <input name ="img_ine" type="file" class="form-control  @error('img_ine') is-invalid @enderror" value="{{old('img_ine')}}">
                            @error('img_ine')
                            <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                        </div>
                        <div class="col-sm-12 col-md-4 col-lg-4">
                            <label for="img_curp" class="form-label">Foto CURP:</label><br>
                            <input name ="img_curp" type="file" class="form-control  @error('img_curp') is-invalid @enderror" value="{{old('img_curp')}}">
                    
                            @error('img_curp')
                            <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                        </div>
                        <div class="col-sm-12 col-md-4 col-lg-4">
                            <label for="img_cartilla_militar" class="form-label">Foto de la Cartilla Militar:</label><br>
                            <input name ="img_cartilla_militar" type="file" class="form-control  @error('tipo_licencia') is-invalid @enderror" value="{{old('tipo_licencia')}}">
                            @error('img_cartilla_militar')
                            <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                        </div>
                    </div>                                   
            </div>
            <div class="card-footer d-flex bd-highlight">
                
                    
                    <div class="col-sm-12 col-md-6 col-lg-6">
                        <button type="submit" class="mb-2 mr-2 btn btn-success">Almacenar Informacion</button>
                    </div>
                    <div class="col-sm-12 col-md-6 col-lg-6 text-end">
                        <a href="{{ route('dashboard.index2') }}" class="btn btn-outline-danger" id="salirT">Cancelar y Salir</a>
                    </div>
                
                   
            </div>
        </div>
    </form>        
@endsection

@section('scriptPropios')

@endsection