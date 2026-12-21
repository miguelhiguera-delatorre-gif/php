<?php
//FUNCIÓN TIPO PROCEDIMIENTO
//tengo que recibir un array y una cadena de texto : sobreescribir o ampliar
//sobreescribir borra todo el array y pone todos los numeros 
//ampliar ademas de los numeros que ya hay los añade

function escribirNumerosMod(string $nombre, array $numeros): void{

    if ($nombre === "sobreescribir") {
        $archivo = fopen("datosEjercicio7.txt", "w");
        foreach ($numeros as $numero) {
            fwrite($archivo, $numero . "\n");
        }
    } else if ($nombre === "ampliar") {

        $archivo = fopen("datosEjercicio7.txt", "a");

        foreach ($numeros as $numero) {
            fwrite($archivo, $numero . "\n");
        }

    fclose($archivo);
    }
}
