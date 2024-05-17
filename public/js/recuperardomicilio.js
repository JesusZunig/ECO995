$(document).ready(function () {
    var estado = $("#estadoPasado").val();
    var municipio = $("#municipioPasado").val();
    var localidad = $("#localPasado").val();
    var colonia = $("#coloniaPasado").val();
    setTimeout(function () {
        $("#estado").val(estado);
        $("#estado").trigger('change');
    }, 2000);
    setTimeout(function () {
        $("#municipio").val(municipio);
        $("#municipio").trigger('change');
    }, 3000);
    setTimeout(function () {
        $("#local").val(localidad);
        $("#local").trigger('change');
    }, 4000);
    setTimeout(function () {
        $("#colonia").val(colonia);
        $("#colonia").trigger('change');
    }, 5000);
});