<?php 
function leerFichero($ruta): void{
    //Solo lectura
    $archivo = fopen($ruta, "r");

    // leemos el archivo linea por linea, feof para comrpobar si hemos llegado al final del txt
    while (!feof($archivo)) {

        // fgets - > leemos una linea
        $linea = fgets($archivo);

        // comprobamos que no este vacia
        if ($linea !== false) {
            echo $linea;
            echo"<br>";
        }
    }

    fclose($archivo);
}

?>