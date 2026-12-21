<?php

// funcion para escribir tres numeros en un archivo
function escribirTresNumeros($num1, $num2, $num3) {

    // abrimos el txt
    // si no existe, lo crea gracias a w
    $archivo = fopen("datosEjercicio.txt", "w");

    // escribimos los tres numeros, uno por linea
    fwrite($archivo, $num1 . "\n");
    fwrite($archivo, $num2 . "\n");
    fwrite($archivo, $num3 . "\n");

    // cerramos
    fclose($archivo);
}

?>
