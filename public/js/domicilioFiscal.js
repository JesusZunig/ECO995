$(document).ready(function () {

    $("#info").click(function (e) {
        e.preventDefault();
        id = $("#info").val();

        $.ajax({
            method: "POST",
            url: '/Domicilio/consultar/Fiscal',
            data: { id: id, _token: $("meta[name=csrf-token]").attr("content") },
            dataType: "JSON",
        }).done(function (res) {
            Estado = res.estado;
            municipio = res.municipio;
            localidad = res.localidad;
            colonia = res.colonia;

            if (res.estado == "NAYARIT") {
                $("#estado").val(res.estado);
                $("#estado").trigger('change');

                setTimeout(function () {
                    Funcionmunicipio(municipio, localidad, colonia);
                }, 1000);

            } else {
                $("#estado").val(res.estado);
                $("#estado").trigger('change');
                $("#municipio").val(res.municipio);
                $("#local").val(res.localidad);
                $("#colonia").val(res.colonia);
            }

            $("#calle").val(res.calle);
            $("#n_interior").val(res.n_interior);
            $("#n_exterior").val(res.n_exterior);
            $("#calle_1").val(res.calle_1);
            $("#calle_2").val(res.calle_2);
            $("#referencias_c").val(res.referencias_c);
            $("#coordenadas_x").val(res.coordenadas_x);
            $("#coordenadas_y").val(res.coordenadas_y);
            $("#codigo_postal").val(res.codigo_postal);


        });
    });

});

function Funcionmunicipio(municipio, localidad, colonia) {
    $("#municipio").val(municipio)
    $("#municipio").trigger('change');

    setTimeout(function () {
        Funcionlocalidad(localidad, colonia);
    }, 1000);
}

function Funcionlocalidad(localidad, colonia) {
    $("#local").val(localidad)
    $("#local").trigger('change');

    setTimeout(function () {
        Funcioncolonia(colonia);
    }, 1000);
}

function Funcioncolonia(colonia) {
    $("#colonia").val(colonia)
    $("#colonia").trigger('change');
}