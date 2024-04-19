$(document).ready(function () {    
    SelectOrInput();
});

function SelectOrInput() {
    $("#estado").on("change", function () {
        var estado = $("#estado").val();        
        if (estado == "NAYARIT") {            
            var SelectMunicipio =
                '<select id="municipio" name="municipio" class="form-select nuevoSelect2">' +
                "</select>";
            $("#municipio").replaceWith(SelectMunicipio); //REEMPLAZA EL INPUT POR UN SELECT

            var SelectLocalidad =
                '<select id="local" name="local" class="form-select nuevoSelect2">' +
                "</select>";
            $("#local").replaceWith(SelectLocalidad); //REEMPLAZA EL INPUT POR UN SELECT

            var SelectColonia =
                '<select id="colonia" name="colonia" class="form-select nuevoSelect2">' +
                "</select>";
            $("#colonia").replaceWith(SelectColonia); //REEMPLAZA EL INPUT POR UN SELECT
            // select2
            $('.nuevoSelect2').select2({
                theme: 'bootstrap-5'
            });
            // traer los municipios de nayarit
            $.ajax({
                method: "POST",
                url: "/municipio",
                data: {
                    _token: $("meta[name=csrf-token]").attr("content")},
                dataType: "JSON",
            }).done(function (res) {
                var options ='<option value="0">Seleccione</option>';
                for (var i = 0; i < res.length; i++) {
                    options += `<option value="${res[i].municipio}">${res[i].municipio}</option>`;
                }
                $("#municipio").html("");                    
                $("#municipio").append(options);    
                DependientesMunicipios();  
                DependientesLocalidades();              
            });

            //SINO ES NAYARIT HAZ ESTO
        } else {            
            $('.nuevoSelect2').select2('destroy');

            var inputMunicipio = `<input class="form-control" type="text" id="municipio" name="municipio" placeholder="Municipio" onchange="acento(this,'municipio')" oninput="mayusculas(this);">`;
            $("#municipio").replaceWith(inputMunicipio); //REEMPLAZA EL SELECT POR UN INPUT

            var inputLocalidad =
            `<input class="form-control" type="text" id="local" name="local" placeholder="Localidad" onchange="acento(this,'local')" oninput="mayusculas(this);">`;
            $("#local").replaceWith(inputLocalidad); //REEMPLAZA EL SELECT POR UN INPUT

            var inputColonia =
            `<input class="form-control" type="text" id="colonia" name="colonia" placeholder="Colonia" onchange="acento(this,'colonia')" oninput="mayusculas(this);">`;
            $("#colonia").replaceWith(inputColonia); //REEMPLAZA EL SELECT POR UN INPUT
        }
    });
}

function DependientesMunicipios() { // la funcion se ejecuta despues de haber creado el select, sino error del DOM tratara de ejecutar un scrip para algo que aun no existe
    $("#municipio").on("change", function () { // si el municipio cambia
        municipio = $("#municipio").val();  // obtener el valor         
        $.ajax({    // enviar al controlador
            method: "POST",     // metodo de envio post, get, etc
            url: "/localidad",  // rura, verificar en el auth esta ruta junto con el metodo de envio
            data: {         // se envia el token y la variable
                _token: $("meta[name=csrf-token]").attr("content"),
                municipio: municipio},
            dataType: "JSON",
        }).done(function (res) {  // se recibe respuesta del controlador
            // se crean las opciones y almacenan en una variable para ejecutar
            var options =   
                '<option value="0">Seleccione</option>';
            for (var i = 0; i < res.length; i++) {
                options += `<option value="${res[i].localidad}">${res[i].localidad}</option>`;
            }
            options += '<option value="1">Otra/No Aplica</option>';
            // se limpia el select por si tenia un valio anterior y se agregan las nuevas opciones
            $("#local").html("");                
            $("#local").append(options);                    
        });
    });
}

function DependientesLocalidades() {
    $("#local").on("change", function () {
        var local = $("#local").val();
        $.ajax({
            method: "POST",
            url: "/colonia",
            data: {
                _token: $("meta[name=csrf-token]").attr("content"),
                localidad: local
            },
            dataType: "JSON",
        }).done(function (res) {            
            var option =
                '<option value="0">Seleccione</option>';
            for (var i = 0; i < res.length; i++) {
                option += `<option value="${res[i].colonia}">${res[i].colonia}</option>`;
            }
            option += '<option value="1">Otra/No Aplica</option>';
            $("#colonia").html("");                
            $("#colonia").append(option);
        });
    });
}


