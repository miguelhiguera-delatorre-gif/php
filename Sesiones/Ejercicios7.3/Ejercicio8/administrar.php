<?php
session_start();

//ELIMINAR
if (isset($_POST['eliminar'])) {
    $palabra = $_POST['eliminar'];

    unset($_SESSION['diccionario'][$palabra]);

    header("Location: administrar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administracion de pares de palabras</title>
    <style>
        button {
            border: 1px solid blue;
            padding: 5px;
            background-color: gray;
        }

        td {
            padding: 5px;
        }

        table {
            text-align: center;
        }

        th {
            background-color: lightblue;
            padding: 10px;
        }
    </style>
</head>

<body>

    <form method="post">
        <button type="submit" name="nuevo">Añadir nueva palabra</button>
        <button type="submit" name="reinicio">Reiniciar a por defecto</button>
        <button type="submit" name="regresar">Regresar a la pagina principal</button>
    </form>
    <hr>
    <?php
    // TABLA PARA MOSTRAR EL ARRAY PALABRA+TRADUCCION

    echo "<table border='1'>";
    echo "<th>INGLES</th>";
    echo "<th>ESPAÑOL</th>";
    echo "<th>Boton de borrar</th>";
    foreach ($_SESSION['diccionario'] as $palabra => $traduccion) {

        echo "<tr>";
        echo "<td>";
        echo $palabra;
        echo "</td>";
        echo "<td>";
        echo $traduccion;
        echo "</td>";
        echo "<td>";

        echo "<form method='post'>";
        echo "<button type='submit' name='eliminar' value='$palabra'>Eliminar</button>";
        echo "</form>";

        echo "</td>";
        echo "</tr>";
    }

    echo "</table>";
    ?>

    <?php
    //BOTON PARA AÑADIR UNA NUEVA PALABRA
    if (isset($_POST['nuevo'])) {
        header("Location: nueva.php");
        exit;
    }

    //BOTON PARA REINICIAR
    if (isset($_POST['reinicio'])) {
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

    //BOTON PARA REGRESAR A PAGINA PRINCIPAL
    if (isset($_POST['regresar'])) {
        header("Location: ejercicio8.php");
        exit;
        //Tambien se podria:
        //<a href="ejercicio8.php">
        //<button type="button">Regresar</button>
        // </a>
    }

    ?>

</body>

</html>