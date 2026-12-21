<?php

require_once 'Empleado.php';

session_start();

if (isset($_POST['btnAumentar']) && isset($_POST['posicion'])) {
    $posicion = $_POST['posicion'];

    $_SESSION['empleados'][$posicion]->aumentarSueldo();
}

foreach ($_SESSION['empleados'] as $posicion => $empleado) {
    echo $empleado->getNombre();
    echo "<br>";
    echo $empleado->getSueldo() . "€";
    echo "<br>";
    $empleado->pagarImpuestos();
    
    echo "<br>";

    echo '<form method="post">';
    echo '<input type="hidden" name="posicion" value="' . $posicion . '">';
    echo '<button type="submit" name="btnAumentar">Aumentar 100€</button>';
    echo '</form>';
    
    echo "<hr>";
  
}

if (empty($_SESSION['empleados'])) {
    echo "No hay empleados ,todavía :)";
    echo "<br><br>";
} 

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado</title>
</head>

<body>
    <a href="index.php">Volver a la pagina principal</a>
</body>

</html>
