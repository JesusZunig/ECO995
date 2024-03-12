document.addEventListener("DOMContentLoaded", function () {
    var checkboxEstado = document.getElementById("otro2");
    var otroCampo = document.getElementById("otroCampo2");

    checkboxEstado.addEventListener("change", function () {
        if (checkboxEstado.checked) {
            otroCampo.style.display = "block";
        } else {
            otroCampo.style.display = "none";
        }
    });
});
document.addEventListener("DOMContentLoaded", function () {
    var checkboxEstado = document.getElementById("otro1");
    var otroCampo = document.getElementById("otroCampo1");

    checkboxEstado.addEventListener("change", function () {
        if (checkboxEstado.checked) {
            otroCampo.style.display = "block";
        } else {
            otroCampo.style.display = "none";
        }
    });
});
