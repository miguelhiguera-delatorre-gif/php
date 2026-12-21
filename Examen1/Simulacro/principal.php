<?php
require_once "Nota.php";

session_start();
// Si no existe el usuario dentro del array de sesion lo mando al login
// por lo que no se puede acceder a esta pagina sin un usuario creado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Si le doy a crear nota
if (isset($_POST['crearNota'])) {

    $titulo = $_POST['titulo'];
    $texto = $_POST['texto'];

    if (!empty($titulo) && !empty($texto)) {

        $nota = new Nota($titulo, $texto);
        //Vamos a escribir los datos en un fichero 
        //Abrimos el fichero en modo añadir
        $fichero = fopen("notas.dat", "a");
        //Escribimos los datos en el fichero
        fwrite($fichero, $_SESSION['usuario'] . ";" . $nota->getTitulo() . ";"
            . $nota->getTexto() . ";" . $nota->getCreacion() . "\n");

        fclose($fichero);

        //=============================IMPORTANTE===================================
        //Esto evita que cuando recargue la pagina se escriba otra vez la misma nota
        header("Location: principal.php");
        exit();
    } else {
        $error = "Debes rellenar todos los campos";
    }
}

// Si pulso el boton de eliminar
if (isset($_POST['eliminarNota'])) {

    //recojo la posicion en la que estamos con el input hidden que tiene la posicion
    $indice = $_POST['indiceEliminar'];
    // Leemos todas las notas del fichero
    $notas = file("notas.dat");

    // Abrimos el fichero en modo escritura
    $fichero = fopen("notas.dat", "w");

    // Recorremos todas las notas
    for ($i = 0; $i < count($notas); $i++) {

        // Si la posicion no coincide con la que queremos eliminar
        if ($i != $indice) {

            // Escribimos la nota en el fichero
            fwrite($fichero, $notas[$i]);
        }
    }

    // Cerramos el fichero
    fclose($fichero);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina principal</title>
</head>

<body>
    <h1>Pagina principal</h1>

    <h2>Bienvenido, <?php echo $_SESSION['usuario']; ?></h2>
    <h3>Crear una nota</h3>
    <p><strong>Ultima nota creada</strong></p>
    <!-- Mostramos los datos de la ultima nota -->
    <?php

    // Leemos todas las notas del fichero
    $notas = file("notas.dat");

    // Comprobamos si hay notas
    if (count($notas) > 0) {

        // Cogemos la ultima nota
        $ultimaNota = explode(";", $notas[count($notas) - 1]);

        // Mostramos el titulo y su fecha
        echo "<p>Titulo: " . $ultimaNota[1] . "</p>";
        echo "<p>Fecha: " . date("d/m/Y H:i", $ultimaNota[3]) . "</p>";
    } else {

        echo "<p style='color: red;'>Todavía no hay ninguna nota creada</p>";
        echo "<br>";
    }

    ?>
    <form method="POST">

        <label>Titulo:</label>
        <input type="text" name="titulo">

        <br><br>

        <label>Texto:</label>
        <textarea name="texto"></textarea>

        <br><br>

        <input type="submit" name="crearNota" value="Crear nota">

    </form>

    <br>
    <!-- doble tabla -->
    <!-- TABLA PARA MOSTRAR LAS NOTAS DEL QUE HA INICIADO SESIÓN -->
    <table border="1">
        <tr>
            <td>

                <!-- TABLA CON EL LISTADO DE NOTAS -->
                <table border="1">
                    <tr>
                        <th>Titulo</th>
                        <th>Fecha</th>
                        <th>Delete</th>
                    </tr>

                    <?php

                    $notas = file("notas.dat");

                    $textoSeleccionado = "";

                    // GET coge datos mediante la url
                    // Si en la url hay nota
                    if (isset($_GET['nota'])) {

                        // Guardo su valor en la variable indice
                        $indice = $_GET['nota'];

                        // Comprobamos que la posicion existe
                        if (isset($notas[$indice])) {

                            // Separo los datos por ;
                            $datosSeleccionados = explode(";", $notas[$indice]);

                            // Si el usuario de notas coincide con el de la sesion
                            if ($datosSeleccionados[0] == $_SESSION['usuario']) {

                                // Guardo la descripcion/texto en la variable textoSeleccionado
                                $textoSeleccionado = $datosSeleccionados[2];
                            }
                        }
                    }

                    // Esto va linea por linea del fichero
                    for ($i = 0; $i < count($notas); $i++) {

                        $datos = explode(";", $notas[$i]);

                        // Si el usuario de las notas coincide con el de la sesión actual muestro sus datos
                        if ($datos[0] == $_SESSION['usuario']) {

                            echo "<tr>";
                            echo "<td><a href='?nota=$i'>" . $datos[1] . "</a></td>";
                            echo "<td>" . date("d/m/Y H:i", $datos[3]) . "</td>";

                            // Formulario para eliminar la nota
                            echo "<td>";
                            echo "<form method='POST' action=''>";
                            echo "<input type='hidden' name='indiceEliminar' value='$i'>";
                            echo "<input type='submit' name='eliminarNota' value='Eliminar'>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    }

                    ?>

                </table>

            </td>

            <!-- ZONA DERECHA PARA MOSTRAR EL TEXTO DE LA NOTA SELECCIONADA -->
            <td>
                <?php echo $textoSeleccionado; ?>
            </td>

        </tr>
    </table>

    <form action="cerrarSesion.php" method="POST">
        <input type="submit" value="Cerrar sesión">
    </form>
</body>

</html>