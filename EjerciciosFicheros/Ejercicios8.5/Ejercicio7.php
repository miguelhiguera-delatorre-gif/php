<?php
// cogemos las funciones escribirNumerosMod y leerContenidoFichero
require_once "Ejercicio5.php";
require_once "Ejercicio6.php";

// Crea código php donde a través de la función escribirNumerosMod 
// escribas en el fichero los números 2, 8, 14. Luego,
// mediante la función leerContenidoFichero muestra el contenido del fichero. 

//Escribimos tres numeros en el fichero 
escribirNumerosMod("sobreescribir",[2,8,14]);
//Mostramos el contenido del fichero 
leerContenidoFichero("datosEjercicio7.txt");
echo "<hr>";

//Ahora con la función escribirNumerosMod amplía el contenido del fichero y añádele los números 33, 11 y 16.
escribirNumerosMod("ampliar", [33,11,16]);
//Muestra nuevamente el contenido del fichero por pantalla. 
leerContenidoFichero("datosEjercicio7.txt");
echo "<hr>";

// Finalmente, escribe el fichero pasándole un array con los número 4, 99, 12 y
// parámetro <<sobreescribir>> para eliminar los datos que existieran previamente. Muestra el contenido del fichero
// por pantalla y un mensaje de despedida.

escribirNumerosMod("sobreescribir",[4,99,12]);
leerContenidoFichero("datosEjercicio7.txt");
echo"<br>";
echo "Bye bye!!!";

?>