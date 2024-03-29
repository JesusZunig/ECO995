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

    $("#img_ine").change(function () {
        const file = this.files[0];
        var tamaño = this.files[0].size; //tamaño del archivo
        var nombre = this.files[0].name; //nombre del archivo con todo y extension
        var ext = nombre.split("."); //extension del archivo
        ext = ext[ext.length - 1];        
        validarImg(file, tamaño, nombre, ext, "IneFre", "Foto INE Frontal", "MuestraIne.jpg", "img_ine");
    });
    $("#img_ine_rev").change(function () {
        const file = this.files[0];
        var tamaño = this.files[0].size; //tamaño del archivo
        var nombre = this.files[0].name; //nombre del archivo con todo y extension
        var ext = nombre.split("."); //extension del archivo
        ext = ext[ext.length - 1];        
        validarImg(file, tamaño, nombre, ext, "IneRev", "Foto INE Reverso", "MuestraIne.jpg", "img_ine_rev");
    });
    $("#img_curp").change(function () {
        const file = this.files[0];
        var tamaño = this.files[0].size; //tamaño del archivo
        var nombre = this.files[0].name; //nombre del archivo con todo y extension
        var ext = nombre.split("."); //extension del archivo
        ext = ext[ext.length - 1];        
        validarImg(file, tamaño, nombre, ext, "Mue_img_curp", "Foto CURP", "CurpMuestra.jpg", "img_curp");
    });
    $("#img_cartilla_militar").change(function () {
        const file = this.files[0];
        var tamaño = this.files[0].size; //tamaño del archivo
        var nombre = this.files[0].name; //nombre del archivo con todo y extension
        var ext = nombre.split("."); //extension del archivo
        ext = ext[ext.length - 1];        
        validarImg(file, tamaño, nombre, ext, "Mue_Img_CSM", "Foto de la Cartilla Militar", "CartillaServicioMilitarMuestra.jpg", "img_cartilla_militar");
    });
});


function validarImg(file, tamaño, nombre, ext, apuntador, error, archivobase, limpieza) {       
    if (file) {
        if (ext == "jpg" || ext == "png" || ext == "jpeg") {
            let reader = new FileReader();
            reader.onload = function (event) {
                $("#"+apuntador).attr("src", event.target.result);
            };
            reader.readAsDataURL(file);
        } else {
            alert("La extension ( ." + ext + " ) No es valida para-> "+ error +" ,verifique!!");
            $("#"+apuntador).attr("src", "../imagenes/muestra/"+archivobase);
            $("#"+limpieza).val("");
        }
    }
}
