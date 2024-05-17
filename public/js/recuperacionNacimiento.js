$(document).ready(function () {
    var estado = $("#estado").val();
    var municipio = $("#municipio").val();
    var localidad = $("#localidad").val();
    setTimeout(function () {
        $("#estado_de_nacimiento").val(estado);
        $("#estado_de_nacimiento").trigger('change');
    }, 2000);
    setTimeout(function () {
        $("#MunNac").val(municipio);
        $("#MunNac").trigger('change');
    }, 3000);
    setTimeout(function () {
        $("#LocNac").val(localidad);
        $("#LocNac").trigger('change');
    }, 4000);
});