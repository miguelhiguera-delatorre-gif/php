<?php

require_once "funciones.php";

session_start();

//Si no existe un usuario que ha iniciado sesion lo mando al login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

//Recojo el usuario que ha iniciado sesion
$usuario = $_SESSION['usuario'];

// Si no existe el array de session reservas , lo creamos vacio
if (!isset($_SESSION['reservas'])) {
    $_SESSION['reservas'] = [];
}

//cuando pulsamos el boton de reserva creamos un objeto reserva 
//y guardamos esa reserva dentro del array de session del usuario
if (isset($_POST['btnReserva'])) {

    //Recojo todos los valores
    $instalacion = $_POST['instalacion'];
    $dia = $_POST['dia'];
    $hora = $_POST['hora'];

    // Creamos la reserva
    $reserva = new Reserva($usuario, $instalacion, $dia, $hora);

    //Calculamos el precio
    $reserva->calcularPrecio();

    //Guardamos dentro del array de session reservas la reserva del usuario
    $_SESSION['reservas'][$usuario][] = serialize($reserva);

    //Guardo la ultima reserva en la sesion
    $_SESSION['ultima'] = Reserva::$ultima;
    $_SESSION['fecha'] = Reserva::$fecha;

    //Redirijo a la misma pagina para evitar que se repita el formulario
    header("Location: reservas.php");
    exit();


    
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas</title>
</head>

<body>
    <h1>Reservas</h1>
    <?php
    //Muestro el numero de reservas del usuario
    echo "Total de reservas: " . contarReservas($usuario);
    ?>
    <!-- ESTATICOS -->
    <?php
    //Si existe una ultima reserva
    if (isset($_SESSION['ultima'])) {
        echo "Ultima reserva: " . $_SESSION['ultima'];

        echo "<br>";

        echo "Fecha: " . date("d-m-Y H:i:s", $_SESSION['fecha']);
    }
    ?>
    <form method="post">
        Instalacion:
        <select name="instalacion">
            <option value="Padel">Padel</option>
            <option value="Tenis">Tenis</option>
            <option value="Futbol">Futbol</option>
        </select>

        <br>

        Dia:
        <input type="date" name="dia">

        <br>

        Hora:
        <select name="hora">
            <option value="10">10:00</option>
            <option value="12">12:00</option>
            <option value="16">16:00</option>
            <option value="18">18:00</option>
        </select>

        <br>

        <button type="submit" name="btnReserva">Reservar</button>
    </form>

    <!-- TABLA -->
    <h2>Mis reservas</h2>

    <table border="1">
        <tr>
            <th>Instalacion</th>
            <th>Dia</th>
            <th>Hora</th>
            <th>Precio</th>
        </tr>

        <?php
        //Si el usuario tiene reservas hechas
        //Se puede sustituir por esto 
        // $reservas = obtenerReservas($usuario);
        // foreach ($reservas as $reserva) {

        if (isset($_SESSION['reservas'][$usuario])) {

            foreach ($_SESSION['reservas'][$usuario] as $reservaSerializada) {

                // Recupero el objeto reserva de la sesion
                $reserva = unserialize($reservaSerializada);
        ?>

                <tr>
                    <td><?php echo $reserva->getInstalacion(); ?></td>
                    <td><?php echo $reserva->getDia(); ?></td>
                    <td><?php echo $reserva->getHora(); ?></td>
                    <td><?php echo $reserva->getPrecio(); ?> €</td>
                </tr>

        <?php
            }
        } else {
            echo "<tr><td colspan='4'>Todavia no tienes reservas</td></tr>";
        }
        ?>

    </table>

</body>

</html>