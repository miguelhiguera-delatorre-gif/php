<?php
session_start();

// Si ya hay un usuario iniciado, lo mando a principal
if (isset($_SESSION['alumno'])) {
    header("Location: principal.php");
    exit();
}

//Si pulso el boton de iniciar sesion
if (isset($_POST['btnInicarSesion'])) {
    $nombre = $_POST['nombre'];
    $contraseña = $_POST['contraseña'];

    // Compruebo que los campos no esten vacios
    if (!empty($nombre) && !empty($contraseña)) {
        // Abro el fichero para leer los alumnos
        $alumnos = file("alumnos.dat");

        $correcto = false;

        // Recorro todos los alumnos
        for ($i = 0; $i < count($alumnos); $i++) {

            // Separo el usuario y la contraseña
            $datos = explode(";", $alumnos[$i]);

            // Compruebo si coinciden los datos
            if ($datos[0] == $nombre && trim($datos[1]) == $contraseña) {
                $correcto = true;
            }
        }

        // Si los datos son correctos inicio sesion
        if ($correcto) {
            //Inicio sesion con el nombre de ese alumno
            $_SESSION['alumno'] = $nombre;
            //Guardo el nombre en una cookie 20 dias
            setcookie("ultimoUsuario", $nombre, time() + (20 * 24 * 60 * 60));

            header("Location: principal.php");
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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <h1>Iniciar Sesión</h1>
    <form method="post">
        <input type="text" name="nombre" value="<?php
                                                if (isset($_COOKIE['ultimoUsuario'])) {
                                                    echo htmlspecialchars($_COOKIE['ultimoUsuario']);
                                                }
                                                ?>">
        <br>
        <input type="password" name="contraseña"><br><br>
        <button type="submit" name="btnInicarSesion">Iniciar sesión</button>
    </form>

    <br>
    <?php
    if (isset($mensaje)) {
        echo $mensaje;
    }
    ?>
    <br>
    <a href="registro.php">
        <button>Registrarse</button>
    </a>
</body>

</html>