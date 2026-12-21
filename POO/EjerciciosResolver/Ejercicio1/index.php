<?php

require_once 'Empleado.php';

session_start();

if (!isset($_SESSION['empleados'])) {
    $_SESSION['empleados'] = [];
}



if (isset($_POST['btnEnviar'])) {

    $nombre = $_POST['nombre'];
    $sueldo = $_POST['sueldo'];

    //Meto el nombre y sueldo dentro de empleado
    $empleado = new Empleado($nombre, $sueldo);
    //Meto ese empleado dentro de empleados
    $_SESSION['empleados'][] = $empleado;
}

if (isset($_POST['eliminar'])) {
    $_SESSION['empleados'] = [];
}

if (isset($_POST['btnFichero'])) {
    //Abrimos o creamos el fichero
    $fichero = fopen("empleados.txt", "w");

    foreach ($_SESSION['empleados'] as $empleado) {
        fwrite($fichero, $empleado->getNombre() . " - " . $empleado->getSueldo() . "\n");
    }

    fclose($fichero);
}

if (isset($_POST['btnModificar'])) {
    $nombre = $_POST['nombreModificar'];
    $sueldo = $_POST['sueldoModificar'];

    foreach ($_SESSION['empleados'] as $empleado) {
            $empleado->asigna($nombre, $sueldo);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
</head>

<body>
    <form method="post">
        <h2>Crear empleados</h2>
        Nombre:<input type="text" name="nombre"><br>
        Sueldo:<input type="number" name="sueldo"><br>
        <button type="submit" name="btnEnviar">Enviar datos</button>
        <button type="submit" name="eliminar">Eliminar</button>
    </form>

    <br>

    <form method="post" action="Listado.php">
        <h2>Otra pagina</h2>
        <button type="submit">Ver listado de empleados</button>
    </form>

    <form method="post">
        <button type="submit" name="btnFichero">Guardar en fichero</button>
    </form>

    <br>

    <form method="post">
        <h2>Modificar sueldo</h2>
        Nombre:<input type="text" name="nombreModificar"><br>
        Nuevo sueldo:<input type="number" name="sueldoModificar"><br>
        <button type="submit" name="btnModificar">Modificar sueldo</button>
    </form>


</body>

</html>