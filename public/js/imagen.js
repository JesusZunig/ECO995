$(document).ready(function () {
 $("#img_usuario").change(function () {
        var x = "Imagen Seleccionada"; //solicitar el nombre
        $("#labeltexto").text(x); //agregarlo al nombre de la foto
        const file = this.files[0];
        var tamaño = this.files[0].size; //tamaño del archivo
        var nombre = this.files[0].name; //nombre del archivo con todo y extension
        var ext = nombre.split("."); //extension del archivo
        ext = ext[ext.length - 1];

        if (file) {
            if (ext == "jpg" || ext == "png" || ext == "jpeg") {
                let reader = new FileReader();
                reader.onload = function (event) {
                    $("#fotAct").attr("src", event.target.result);
                };
                reader.readAsDataURL(file);
            } else {
                alert("La extension ( ." + ext + " ) No es valida,verifique!!");
                $("#fotAct").attr("src", "/imagenes/SinUser.png");
                $("img_usuario").val("");
            }
        }
    });
});