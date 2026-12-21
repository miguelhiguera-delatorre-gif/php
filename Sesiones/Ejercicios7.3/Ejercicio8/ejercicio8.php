<?php 
session_start();

// SESSION
// session_start() inicia o recupera una sesión existente.
// Las sesiones permiten guardar información en el servidor y utilizarla
// en diferentes páginas mientras el usuario navega.

// Comprobamos si todavía no existe un diccionario guardado en la sesión.
if (!isset($_SESSION['diccionario'])) {

    // Si no existe, creamos el diccionario y lo guardamos en la sesión.
    // $_SESSION['diccionario'] permite conservar el array entre visitas
    // a esta página sin tener que volver a crearlo cada vez.
    $_SESSION['diccionario'] = [
        'car' => 'coche',
        'lion' => 'leon',
        'hello' => 'hola',
        'king' => 'rey',
        'kind' => 'amable',
        'knife' => 'cuchillo',
        'thief' => 'ladron',
        'schedule' => 'horario',
        'mandatory' => 'obligatorio',
        'furthermore' => 'ademas',
        'hardworking' => 'trabajador'
    ];
}

// Recuperamos el diccionario guardado en la sesión y lo guardamos
// en una variable normal para trabajar con él.
$diccionario = $_SESSION['diccionario'];

// Comprobamos si se ha pulsado el botón de jugar de nuevo.
if (isset($_POST['jugar'])) {

    // Eliminamos la cookie poniendo una fecha de caducidad en el pasado.
    // Así, el navegador elimina la cookie llamada 'palabras'.
    setcookie('palabras', '', time() - 3600, '/');

    // Recargamos la página para empezar una partida nueva.
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// COOKIES
// Comprobamos si ya existe una cookie llamada 'palabras'.
// Esta cookie guarda las palabras aleatorias de la partida actual.
if (isset($_COOKIE['palabras'])) {

    // Las cookies guardan información como texto.
    // unserialize() convierte el texto de la cookie nuevamente en un array.
    // Así recuperamos las mismas palabras que se mostraron anteriormente.
    $aleatorias = unserialize($_COOKIE['palabras']);

} else {

    // Si no existe la cookie, seleccionamos 5 palabras aleatorias
    // del diccionario utilizando array_rand().
    $aleatorias = array_rand($diccionario, 5);

    // serialize() convierte el array de palabras en un texto.
    // Esto es necesario porque las cookies no pueden guardar arrays directamente.
    //
    // setcookie() crea una cookie llamada 'palabras' que contiene ese texto.
    // time() + 3600 indica que la cookie caducará dentro de una hora.
    // '/' indica que la cookie estará disponible en todo el sitio web.
    setcookie('palabras', serialize($aleatorias), time() + 3600, '/');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio8</title>
</head>
<style>
    body{font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif; background-color: azure;}
    
</style>
<body>

<h2>Traduce estas palabras al español</h2>

<?php

    echo "<form method='post'>";
    foreach ($aleatorias as $palabra) {
        echo $palabra;
        echo "<br>";
        echo "<input type='text' name='$palabra'><br>";
    }

    echo "<br>";
    echo "<button type='submit'>Aceptar</button>";
    echo "<button type='submit' name='jugar'>Jugar de nuevo</button>";
    echo "</form>";

    // Comprobamos si se ha enviado el formulario
    if (isset($_POST['car']) || isset($_POST['lion']) || isset($_POST['hello']) || isset($_POST['king']) || isset($_POST['kind']) || isset($_POST['knife']) || isset($_POST['thief']) || isset($_POST['schedule']) || isset($_POST['mandatory']) || isset($_POST['furthermore']) || isset($_POST['hardworking'])) {

        // Recorremos las mismas palabras que se mostraron anteriormente
        foreach ($aleatorias as $palabra) {
            
            if (isset($_POST[$palabra])) {
              
                // strtolower convierte a minúsculas y trim elimina espacios sobrantes
                if (strtolower(trim($_POST[$palabra])) == $diccionario[$palabra]) {

                    echo "<p style='color:green'>$palabra: ¡Correcto!</p>";
                }else if(is_numeric($_POST[$palabra])){

                     echo "<p style='color:red'>$palabra: Es numerico</p>";
                } else if (strtolower(trim($_POST[$palabra])) != $diccionario[$palabra]){

                    echo "<p style='color:red'>$palabra: Incorrecto. La respuesta era " . $diccionario[$palabra] . "</p>";

                }
            }
        }
    }
?>

<hr>
<form method="post" action="administrar.php">
    <button type="submit">Administrar los pares de palabras</button>
</form>

</body>
</html>
