$(document).ready(function () {
    $("#SinTelefono").click(function (e) {
        e.preventDefault();
        $("#celular").val("0000000000");
        $("#t_casa").val("0000000000");
        $("#t_alterno").val("0000000000");
        $("#email").val("NOAPLICA@GMAIL.COM");
        $("#facebook").val("NO APLICA");
        $("#twitter").val("@NO-APLICA");
        $("#instagram").val("NO-APLICA");
    });
});