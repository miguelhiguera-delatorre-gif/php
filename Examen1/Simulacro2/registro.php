<?php
session_start();

// Si ya hay un usuario iniciado, lo mando a la pagina principal
if (isset($_SESSION['alumno'])) {
    header("Location: principal.php");
    exit();
}

if (isset($_POST['btnRegistro'])) {

    $nombre = $_POST['nombre'];
    $contraseña = $_POST['contraseña'];

    // Comprobar que los campos no estan vacios
    if (!empty($nombre) && !empty($contraseña)) {
        //Comprobar que el alumno no existe previamente
        // Leer los usuarios del fichero
        $alumnos = file("alumnos.dat");
        $contador = 0;

        // Recorrer todos los alumnos
        for ($i = 0; $i < count($alumnos); $i++) {

            $datos = explode(";", $alumnos[$i]);

            if ($datos[0] == $nombre) {
                $contador++;
            }
        }

        if($contador>0){
            echo "El usuario ya existe";
        }else{
            $fichero = fopen("alumnos.dat", "a");

            fwrite($fichero, $nombre . ";" . $contraseña . "\n");

            fclose($fichero);

            header("Location: login.php");
            exit();
        }
    }else{
        echo "Debes rellenar todos los campos";
    }
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>

<body>
    <form method="post">
        Alumno: <input type="text" name="nombre"><br>
        Contraseña <input type="password" name="contraseña"><br><br>
        <button type="submit" name="btnRegistro">Registrarse</button>
    </form>
</body>

</html>
