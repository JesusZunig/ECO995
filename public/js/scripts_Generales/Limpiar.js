$(document).ready(function () {
    $("#limpiar").click(function () {
        $("#Nombre_Alumno").val("");
        $("#Telefono").val("");
        $("#Correo").val("");
        $("#Nivel").val("");
        $("#Fecha_Inscripcion").val("");
    });

    $("#limpiar2").click(function () {
        $("#Folio").val("");
        $("#fecha_pago").val("");
        $("#Mes_pagado").val("");
        $("#Monto").val("");
        $("#Anio_pagado").val("");
        $("#Forma_pago").val("");
        $("#Quien_cobra").val("");
    });
});