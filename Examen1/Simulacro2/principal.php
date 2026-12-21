<?php

//==================
// CARGAR CLASE Y SESION
//==================
// Cargamos la clase Prestamo e iniciamos la sesion para poder utilizar sus datos.

require_once "Prestamo.php";
session_start();

//==================
// COMPROBAR USUARIO
//==================
// Comprobamos que existe un usuario conectado. Si no existe, lo mandamos al login.

//Si no existe un usuario que ha iniciado sesion lo mando al login
if (!isset($_SESSION['alumno'])) {
    header("Location: login.php");
    exit();
}

//Recojo el usuario que ha iniciado sesion
$usuario = $_SESSION['alumno'];

//==================
// INICIALIZAR ARRAY DE PRESTAMOS
//==================
// Comprobamos si existe el array de prestamos en la sesion y, si no existe, lo creamos.

// Si no existe el array de session prestamos , lo creamos vacio
if (!isset($_SESSION['prestamos'])) {
    $_SESSION['prestamos'] = [];
}

//==================
// CREAR UN NUEVO PRESTAMO
//==================
// Recogemos los datos del formulario, comprobamos la disponibilidad y guardamos el nuevo prestamo si esta libre.

if (isset($_POST['btnPrestar'])) {
    //Recojo todos los valores
    $material = $_POST['material'];
    $dia = $_POST['fecha'];
    $turno = $_POST['turno'];

    $contador = 0;

    //Vamos a buscar y recorrer prestamos solicitados de otros usuarios
    // 1. $usuarioPrestamo: recoge el nombre del usuario (María, Miguel...).
    // 2. $listaPrestamos: recoge todos los préstamos de ese usuario.
    // 3. $prestamoSerializado: recoge cada préstamo guardado.
    // 4. unserialize(): recupera el objeto Prestamo.
    foreach ($_SESSION['prestamos'] as $usuarioPrestamo => $listaPrestamos) {

        foreach ($listaPrestamos as $prestamoSerializado) {

            $prestamo = unserialize($prestamoSerializado);
            if (
                $prestamo->getMaterial() == $material &&
                $prestamo->getFecha() == $dia &&
                $prestamo->getTurno() == $turno
            ) {

                $contador++;
            }
        }
    }

    if ($contador == 0) {
        // Creamos el prestamo
        $Prestamo = new Prestamo($usuario, $material, $dia, $turno);
        //Calculamos el precio
        $Prestamo->calcularCoste();

        //Guardamos dentro del array de session alumno la reserva del usuario
        $_SESSION['prestamos'][$usuario][] = serialize($Prestamo);

        //Guardo la ultima reserva en la sesion
        $_SESSION['ultimoMaterial'] = Prestamo::$ultimoMaterial;
        $_SESSION['momentoUltimo'] = Prestamo::$momentoUltimo;
        //Redirijo a la misma pagina para evitar que se repita el formulario
        header("Location: principal.php");
        exit();
    } else {
        echo "Este material ya esta reservado para esa fecha y turno";
    }
}

//==================
// MOSTRAR DETALLES DEL PRESTAMO
//==================
// Comprobamos si se ha seleccionado un prestamo mediante GET y mostramos sus datos.

//Esto comprueba si hemos pulsado alguno de los enlaces y recoge su posición.
if (isset($_GET['indice'])) {
    $indice = $_GET['indice'];
    $prestamoSeleccionado = unserialize($_SESSION['prestamos'][$usuario][$indice]);
    echo "Has solicitado el material: " . $prestamoSeleccionado->getMaterial();
    echo "<br>Fecha: " . $prestamoSeleccionado->getFecha();
    echo "<br>Turno: " . $prestamoSeleccionado->getTurno();
    echo "<br>Coste: " . $prestamoSeleccionado->getCoste() . " euros";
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

    <!--==================
    MOSTRAR USUARIO CONECTADO
    ==================-->
    <!-- Mostramos el nombre del usuario que ha iniciado sesion. -->

    <h1>Pagina principal de <?php echo $usuario; ?></h1>

    <!--==================
    MOSTRAR ULTIMO PRESTAMO
    ==================-->
    <!-- Mostramos el ultimo material solicitado y el momento en el que se creo. -->

    <!-- estaticos -->
    <?php
    //Si existe una ultima reserva
    if (isset($_SESSION['ultimoMaterial'])) {
        echo "Ultima Material solicitado: " . $_SESSION['ultimoMaterial'];

        echo "<br>";

        echo "Momento: " . date("d-m-Y H:i:s", $_SESSION['momentoUltimo']);
    }
    ?>

    <!--==================
    FORMULARIO PARA SOLICITAR PRESTAMO
    ==================-->
    <!-- Formulario para seleccionar el material, la fecha y el turno que queremos reservar. -->

    <form method="post">
        Material:
        <select name="material">
            <option value="Cámara réflex">Cámara réflex</option>
            <option value="Micrófono inalámbrico">Micrófono inalámbrico</option>
            <option value="Proyector portátil">Proyector portátil</option>
        </select>

        <br>

        Fecha de recogida:
        <input type="date" name="fecha">

        <br>

        Turno:
        <select name="turno">
            <option value="Mañana">Mañana</option>
            <option value="Mediodia">Mediodia</option>
            <option value="Tarde">Tarde</option>
        </select>

        <br>

        <button type="submit" name="btnPrestar">Solicitar Prestamo</button>
    </form>

    <!--==================
    CERRAR SESION
    ==================-->
    <!-- Enlace para cerrar la sesion del usuario. -->

    <a href="logout.php">
        <button>Cerrar sesion</button>
    </a>

    <hr>

    <!--==================
    TABLA PARA MOSTRAR PRESTAMOS
    ==================-->
    <!-- Mostramos los prestamos del usuario conectado y permitimos seleccionar uno mediante GET. -->

    <!-- TABLA PARA MOSTRAR DATOS -->
    <table border="1">
        <tr>
            <th>Material</th>
            <th>Fecha</th>
            <th>Turno</th>
            <th>Coste</th>
        </tr>

        <!-- parte de php de la tabla -->
        <!-- tambien de enlaces y utilizar get -->
        <?php
        $contador = 0;
        if (isset($_SESSION['prestamos'][$usuario])) {
            foreach ($_SESSION['prestamos'][$usuario] as $indice => $prestamoSerializado) {
                $prestamo = unserialize($prestamoSerializado);

                echo "<tr>";
                echo "<td><a href='principal.php?indice=" . $indice . "'>" . $prestamo->getMaterial() . "</a></td>";
                echo "<td>" . $prestamo->getFecha() . "</td>";
                echo "<td>" . $prestamo->getTurno() . "</td>";
                echo "<td>" . $prestamo->getCoste() . "</td>";
                echo "</tr>";

                $contador++;
            }
        }
        ?>
    </table>

    <br>

    <!--==================
    ELIMINAR PRESTAMOS
    ==================-->
    <!-- Permitimos eliminar todas las solicitudes del usuario conectado y mostramos un mensaje si no tiene prestamos. -->

    <!-- BORRAR -->
    <form method="post">
        <button type="submit" name="btnDelete">Borrar solicitud de prestamos</button>
    </form>

    <?php
    if (isset($_POST['btnDelete'])) {
        $_SESSION['prestamos'][$usuario] = [];
    }

    if (empty($_SESSION['prestamos'][$usuario])) {
        echo "<p style='color: red;'>El usuario no tiene prestamos todavía</p>";
    }
    ?>

    <br>
    <hr>

    <!--==================
    CONTAR PRESTAMOS
    ==================-->
    <!-- Mostramos el numero total de prestamos realizados por el usuario conectado. -->

    <?php
    echo "Numero total de solicitudes de prestamos:";
    echo $contador;
    ?>

</body>

</html>