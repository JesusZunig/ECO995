function mayusculas(e) {
    // convertir  a mayusculas lo que se solicita
    e.value = e.value.toUpperCase();
}

function quitaracento(texto) {
    //elimina acento de una cadena
    return texto
        .normalize("NFD")
        .replace(
            /([^n\u0300-\u036f]|n(?!\u0303(?![\u0300-\u036f])))[\u0300-\u036f]+/gi,
            "$1"
        )
        .normalize();
}

function acento(inp, variable) {
    //obtiene el texto y lo envia a la funcion para eliminar el acento
    document.getElementById(variable).value = quitaracento(inp.value);
}