<?php

// cogemos las funciones
require_once "ejercicio1.php";
require_once "ejercicio2.php";
require_once "ejercicio3.php";

// escribimos los numeros en el archivo
escribirTresNumeros(4, 4, 4);

// obtenemos la suma de los numeros
$suma = obtenerSuma("datosEjercicio.txt");

// mostramos la suma
echo "La suma de los numeros es: " . $suma . "<br>";

// obtenemos el array de numeros
$numeros = obtenerArrNum("datosEjercicio.txt");

// recorremos el array
foreach ($numeros as $numero) {

    // mostramos cada numero
    echo $numero . "<br>";
}

?>
