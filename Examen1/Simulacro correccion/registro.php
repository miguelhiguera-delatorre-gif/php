<?php
session_start();

// Si ya hay un usuario iniciado, lo mando a reservas
if (isset($_SESSION['usuario'])) {
    header("Location: reservas.php");
    exit();
}

// Si pulso el boton de registrar
if (isset($_POST['btnRegistrar'])) {

    // Recojo los datos
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    // Compruebo que los campos no esten vacios
    if (!empty($usuario) && !empty($contraseña)) {

        // Abro el fichero para leer los usuarios
        $usuarios = file("usuarios.dat");

        $existe = false;

        // Recorro todos los usuarios
        for ($i = 0; $i < count($usuarios); $i++) {

            // Separo el usuario y la contraseña
            $datos = explode(";", $usuarios[$i]);

            // Compruebo si el usuario ya existe
            if ($datos[0] == $usuario) {
                $existe = true;
            }
        }

        // Si el usuario no existe, lo guardo
        if (!$existe) {

            $fichero = fopen("usuarios.dat", "a");

            fwrite($fichero, $usuario . ";" . $contraseña . "\n");

            fclose($fichero);

            // Inicio sesion con el nuevo usuario
            $_SESSION['usuario'] = $usuario;

            header("Location: reservas.php");
            exit();

        } else {
            $mensaje = "El usuario ya existe";
        }

    } else {
        $mensaje = "Debes rellenar todos los campos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>

    <h1>Registro</h1>

    <form method="post">
        Usuario:
        <input type="text" name="usuario">

        <br>

        Contraseña:
        <input type="password" name="contraseña">

        <br>

        <button type="submit" name="btnRegistrar">Registrarse</button>
    </form>

    <?php
    if (isset($mensaje)) {
        echo $mensaje;
    }
    ?>

    <a href="login.php">Iniciar sesion</a>

</body>
</html>