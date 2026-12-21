<!-- Una función (tipo procedimiento, no hay valor devuelto) 
denominada leerContenidoFichero que reciba como
parámetro la ruta del fichero y muestre por pantalla 
el contenido de cada una de las líneas del fichero. -->

<?php 
function leerContenidoFichero($ruta): void{
    //Solo lectura
    $archivo = fopen($ruta, "r");

    // leemos el archivo linea por linea, feof para comrpobar si hemos llegado al final dell txt
    while (!feof($archivo)) {

        // fgets - > leemos una linea
        $linea = fgets($archivo);

        // comprobamos que no este vacia
        if ($linea !== false) {
            echo $linea;
        }
    }

    fclose($archivo);
}

?>