$(document).ready(function () {
    $("#Institucion").on("change", function () {
        var opcion = $("#Institucion").val();
        $.get("/FuerzasArmadas/select/" + opcion, function (data) {
            $("#Grado").empty();
            $.each(data, function (key, value) {
                $("#Grado").append(
                    '<option value="' +
                    value.Grado +
                    '">' +
                    value.Grado +
                    "</option>"
                );
            });
        });
    });
});