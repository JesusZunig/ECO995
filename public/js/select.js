$(document).ready(function () {
    $.post(
        "/estado",
        {
            _token: $("meta[name=csrf-token]").attr("content"),
        },
        function (res) {            
            let estado = JSON.parse(res);
            $("#estado_de_nacimiento").html(estado);
            $('#estado_de_nacimiento').select2({
                theme: 'bootstrap-5'
            });
        }
    );
   
    $("#estado_de_nacimiento").change(function () {
        valor = $("#estado_de_nacimiento").val();        
        entidadNac(valor);
    });
});

function entidadNac(valor) {
    if (valor == "NAYARIT") {
        $("#MuNa").show();
        $.ajax({
            method: "POST",
            url: "/municipio",
            data: { _token: $("meta[name=csrf-token]").attr("content") },
            dataType: "JSON",
        }).done(function (res) {
            var crear =
                '<label for="MunNac" class="form-label">Municipio de Nacimiento:<span class="red"></span></label><select name="MunNac" id="MunNac" class="form-select"><option value="0">Seleccione</option>';
            for (let x = 0; x < res.length; x++) {
                crear += `<option value="${res[x].municipio}">${res[x].municipio}</option>`;
            }
            crear += "</select>";
            $("#MuNa").html("");
            $("#MuNa").append(crear);
            $('#MunNac').select2({
                theme: 'bootstrap-5'
            });
            $("#MunNac").on("change", function () {
                var opcion = $(this).val();
                Municipio(opcion);
            });
        });
    } else {
        $('#MunNac').select2('destroy');
        $('#LocNac').select2('destroy');
        $("#MuNa").show();
        $("#MuNa").html("");
        var crear =
            '<label for="MunNac" class="form-label">Municipio de Nacimiento:<span class="red">***</span></label><input class="form-control" type="text" id="MunNac" name="MunNac"  onchange="acento(this,"MunNac")" oninput="mayusculas(this);">';        
        $("#MuNa").append(crear);
        $("#MunNac").val($("#M").val());
        var crear2 =
            '<label for="LocNac" class="form-label">Localidad de Nacimiento:<span class="red">***</span></label><input class="form-control" type="text" id="LocNac" name="LocNac" onchange="acento(this,"LocNac")" oninput="mayusculas(this);">';
        $("#localidad_de_nacimientos").html("");
        $("#localidad_de_nacimientos").append(crear2);
    }

    /*   $("#MuNa").change(function () {
            val = $("#MuNa").val();
            entidadLoc(val);
        }); */
}
function Municipio(valor) {
    municipio = valor;
    $.ajax({
        method: "POST",
        url: "/localidad",
        data: {
            _token: $("meta[name=csrf-token]").attr("content"),
            municipio: municipio,
        },
        dataType: "JSON",
    }).done(function (res) {
        var options =
            '<label for="LocNac" class="form-label">Localidad de Nacimiento:<span class="red"></span></label><select name="LocNac" id="LocNac" class="form-select"><option value="0">Seleccione</option>';
        for (var i = 0; i < res.length; i++) {
            options += `<option value="${res[i].localidad}">${res[i].localidad}</option>`;
        }
        $("#localidad_de_nacimientos").html(options);
        $('#LocNac').select2({
            theme: 'bootstrap-5'
        });
    });
}
function colonia(valor) {
    colonia = valor;
    $.ajax({
        method: "POST",
        url: "/colonia",
        data: {
            _token: $("meta[name=csrf-token]").attr("content"),
            colonia: colonia,
        },
        dataType: "JSON",
    }).done(function (res) {
        var option =
            '<label for="col" class="form-label">Colonia:<span class="red"></span></label><select name="col" id="col" class="form-select"><option value="0">Seleccione</option>';
        for (var i = 0; i < res.length; i++) {
            option += `<option value="${res[i].colonia}">${res[i].colonia}</option>`;
        }
        $("#colonia").html(option);
        $('#col').select2({
            theme: 'bootstrap-5'
        });
    });
}
