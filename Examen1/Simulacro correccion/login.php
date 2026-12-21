<?php
session_start();

// Si ya hay un usuario iniciado, lo mando a reservas
if (isset($_SESSION['usuario'])) {
    header("Location: reservas.php");
    exit();
}

// Si pulso el boton de iniciar sesion
if (isset($_POST['btnLogin'])) {

    // Recojo los datos
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];

    // Compruebo que los campos no esten vacios
    if (!empty($usuario) && !empty($contraseña)) {

        // Abro el fichero para leer los usuarios
        $usuarios = file("usuarios.dat");

        $correcto = false;

        // Recorro todos los usuarios
        for ($i = 0; $i < count($usuarios); $i++) {

            // Separo el usuario y la contraseña
            $datos = explode(";", $usuarios[$i]);

            // Compruebo si coinciden los datos
            if ($datos[0] == $usuario && trim($datos[1]) == $contraseña) {
                $correcto = true;
            }
        }

        // Si los datos son correctos inicio sesion
        if ($correcto) {

            $_SESSION['usuario'] = $usuario;

            header("Location: reservas.php");
            exit();

        } else {
            $mensaje = "Usuario o contraseña incorrectos";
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
    <title>Login</title>
</head>
<body>

    <h1>Iniciar sesion</h1>

    <form method="post">
        Usuario:
        <input type="text" name="usuario">

        <br>

        Contraseña:
        <input type="password" name="contraseña">

        <br>

        <button type="submit" name="btnLogin">Entrar</button>
    </form>

    <?php
    if (isset($mensaje)) {
        echo $mensaje;
    }
    ?>

    <a href="registro.php">Registrarse</a>

</body>
</html>