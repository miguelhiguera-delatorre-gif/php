<?php
session_start();
//Si hay un usuario dentro del array de sesion lo mando a la pagina principal
if (isset($_SESSION['usuario'])) {
    header("Location: principal.php");
    exit();
}

// COOKIES
$usuarioGuardado = "";
$passwordGuardado = "";

if (isset($_COOKIE['usuario'])) {
    $usuarioGuardado = $_COOKIE['usuario'];
}

if (isset($_COOKIE['password'])) {
    $passwordGuardado = $_COOKIE['password'];
}


// 1. PARTE DE INICIAR SESION Y COMPROBAR QUE EL USUARIO ESTA EN EL FICHERO
$contador = 0;

if (isset($_POST['loginbtn'])) {
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['password'];

    // Compruebo que el usuario esta dentro de el fichero 
    $usuarios = file("usuarios.dat");
    //Recorro el archivo
    for ($i = 0; $i < count($usuarios); $i++) {
        $datos = explode(";", $usuarios[$i]);
        if ($datos[0] == $usuario && $datos[1] == $contraseña) {
            $contador++;
        }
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

    <form method="POST">
        <!-- USUARIO -->
         <!-- Si le he dado a recordar usuario se mostrara en el input el usuario guardado en la cookie -->
        <label>Usuario:</label>
        <input type="text" name="usuario" value="<?php echo $usuarioGuardado; ?>">

        <br><br>

        <!-- CONTRASEÑA -->
        <label>Contraseña:</label>
        <input type="password" name="password" value="<?php echo $passwordGuardado; ?>">

        <br><br>

        <!-- RECORDAR CONTRASEÑA -->
        <input type="checkbox" name="recordar"
            <?php
            if (isset($_COOKIE['usuario'])) {
                echo "checked";
            } ?>>

        <label>Recordar contraseña</label>

        <br><br>

        <!-- INICIAR SESIÓN -->
        <input type="submit" name="loginbtn" value="Iniciar sesion">

    </form>

    <br>

    <!-- ENLACE A REGISTRARSE -->
    <a href="registro.php">
        <button type="button">Registrarse</button>
    </a>

</body>

</html>


<?php
// 1. PARTE DE INICIAR SESION Y COMPROBAR QUE EL USUARIO ESTA EN EL FICHERO 
if (isset($_POST['loginbtn'])) {
    //Si el nombre y contraseña coinciden con la busqueda se le suma uno al contador
    if ($contador > 0) {
        // SESION
        //Si los datos son correctos guardo usuario dentro del array de sesion
        $_SESSION['usuario'] = $usuario;

        //Comprobamos si se ha marcado el checbox de recordar usuario 
        if (isset($_POST['recordar'])) {

            // Guardar usuario y contraseña durante un mes
            setcookie("usuario", $usuario, time() + (30 * 24 * 60 * 60));
            setcookie("password", $contraseña, time() + (30 * 24 * 60 * 60));
        } else {

            // Borrar las cookies si no se marca recordar
            setcookie("usuario", "", time() - 3600);
            setcookie("password", "", time() - 3600);
        }

        header("Location: principal.php");
        exit();
    } else {
        echo "<p style='color: red;'>Credenciales incorrectas, vuelve a intentarlo o inicie sesión</p>";
    }
}

?>