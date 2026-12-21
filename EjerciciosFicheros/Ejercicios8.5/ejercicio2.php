<?php

// funcion para sumar los numeros de un archivo
function obtenerSuma($ruta){

    // abrimos el archivo , r solo lee
    $archivo = fopen($ruta, "r");

    // variable donde guardaremos la suma
    $suma = 0;

    // leemos el archivo linea por linea, feof para comrpobar si hemos llegado al final dell txt
    while (!feof($archivo)) {

        // fgets - > leemos una linea
        $linea = fgets($archivo);

        // comprobamos que no este vacia
        if ($linea !== false) {

            // convertimos la linea a numero y la sumamos
            $suma = $suma + (int)$linea;
        }
    }

    // cerramos 
    fclose($archivo);

    // devolvemos 
    return $suma;
}

?>
