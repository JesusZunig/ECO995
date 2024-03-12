$(document).ready(function () {
    $.post(
        "/estado",
        {
            _token: $("meta[name=csrf-token]").attr("content"),
        },
        function (res) {
            console.log(res);
            let estado = JSON.parse(res);
            $("#Entidad_de_nacimiento").html(estado);
        }
    );
    $("#Entidad_de_nacimiento").change(function () {
        valor = $("#Entidad_de_nacimiento").val();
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
                '<label for="MunNac" class="form-label">Municipio:<span class="red"></span></label><select name="MunNac" id="MunNac" class="form-select GrisMun"><option value="0">Seleccione</option>';
            for (let x = 0; x < res.length; x++) {
                crear += `<option value="${res[x].municipio}">${res[x].municipio}</option>`;
            }
            crear += "</select>";
            $("#MuNa").html("");
            $("#MuNa").append(crear);
            /* valor = $("#M").val();
            $("#MunNac option[value=" + valor + "]").attr("selected", true); */
            $("#MunNac").on("change", function () {
                var opcion = $(this).val();
                Municipio(opcion);
            });
        });
    } else {
        $("#MuNa").show();
        var crear =
            '<label for="MunNac" class="form-label">Municipio:<span class="red">***</span></label><input class="form-control" type="text" id="MunNac" name=MunNac>';
        $("#MuNa").html("");
        $("#MuNa").append(crear);
        $("#MunNac").val($("#M").val());
        var crear2 =
            '<label for="Loc" class="form-label">Localidad:<span class="red">***</span></label><input class="form-control" type="text" id="MunNac" name=MunNac>';
        $("#localidad_de_nacimientos").html("");
        $("#localidad_de_nacimientos").append(crear2);
        var crear3 =
            '<label for="col" class="form-label">Colonia:<span class="red">***</span></label><input class="form-control" type="text" id="MunNac" name=MunNac>';
        $("#colonia").html("");
        $("#colonia").append(crear3);
    }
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
            '<label for="MunNac" class="form-label">Localidad:<span class="red"></span></label><select name="MunNac" id="MunNac" class="form-select GrisMun"><option value="0">Seleccione</option>';
        for (var i = 0; i < res.length; i++) {
            options += `<option value="${res[i].localidad}">${res[i].localidad}</option>`;
        }
        $("#localidad_de_nacimientos").html(options);
    });
}
function Localidad(valor) {
    localidad = valor;
    $.ajax({
        method: "POST",
        url: "/colonia",
        data: {
            _token: $("meta[name=csrf-token]").attr("content"),
            localidad: localidad,
        },
        dataType: "JSON",
    }).done(function (res) {
        var option =
            '<label for="Colonia" class="form-label">Colonia:<span class="red"></span></label><select name="Colonia" id="Colonia" class="form-select GrisMun"><option value="0">Seleccione</option>';
        for (var i = 0; i < res.length; i++) {
            option += `<option value="${res[i].colonia}">${res[i].colonia}</option>`;
        }
        $("#colonia").html(option);
    });
}
/* function Localidad(valor) {
    localidad = valor;
    $.ajax({
        method: "POST",
        url: "/colonia",
        data: {
            _token: $("meta[name=csrf-token]").attr("content"),
            localidad: localidad,
        },
        dataType: "JSON",
    }).done(function (res) {
        var option =
            '<label for="col" class="form-label">Colonia:<span class="red"></span></label><select name="col" id="col" class="form-select GrisMun"><option value="0">Seleccione</option>';
        for (var i = 0; i < res.length; i++) {
            option += `<option value="${res[i].colonia}">${res[i].colonia}</option>`;
        }
        $("#colonia").html(option);
    });
} */
