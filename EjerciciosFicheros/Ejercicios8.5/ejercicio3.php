<?php

// funcion para obtener un array con los numeros del archivo
function obtenerArrNum($ruta) {

    // abrimos el archivo en modo lectura
    $archivo = fopen($ruta, "r");

    // creamos un array vacio
    $numeros = [];

    // leemos el archivo linea por linea
    while (!feof($archivo)) {

        // leemos una linea
        $linea = fgets($archivo);

        // comprobamos que no este vacia
        if ($linea !== false) {

            // añadimos el numero al array
            $numeros[] = (int)$linea;
        }
    }

    // cerramos el archivo
    fclose($archivo);

    // devolvemos el array
    return $numeros;
}

?>
