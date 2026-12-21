<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resgitrar usuario</title>
</head>

<body>
    <h1>Registrar usuario</h1>
    <form method="post">
        <!-- USUARIO NOMBRE-->
        <input type="text" name="nombre"><br>
        <!-- CONTRASEÑA -->
        <input type="password" name="contraseña"><br>
        <!-- SUBIR -->
        <button type="submit" name="registrarbtn">Registrar</button>
        <!-- BORRAR TODO EL FICHERO -->
        <button type="submit" name="deletebtn">Borrar contenido fichero</button>
    </form>
</body>

<h2>Borrar linea del fichero</h2>
<form method="post">
    Introduce la línea del fichero que quieres eliminar<br>
    <input type="number" name="linea"><br>
    <button type="submit" name="lineaDelete">Eliminar</button>
</form>

</html>

<!-- PARTE DE PHP -->
<?php
// BORRAR TODO EL FICHERO
if (isset($_POST['deletebtn'])) {
    $fichero = fopen("usuarios.dat", "w");
    fclose($fichero);
}

// BORRAR LINEA DEL FICHERO
if (isset($_POST['lineaDelete'])) {

    $linea = $_POST['linea'];

    // Leer todas las lineas
    $usuarios = file("usuarios.dat");

    // Abrir el fichero para escribir desde cero
    $fichero = fopen("usuarios.dat", "w");

    // Recorrer todas las lineas
    for ($i = 0; $i < count($usuarios); $i++) {

        // Si no es la linea que queremos borrar
        //linea -1 porque es un array y si decimos uno en realidad seria 0 
        if ($i != $linea - 1) {
            fwrite($fichero, $usuarios[$i]);
        }

    }

    fclose($fichero);
}

if (isset($_POST['registrarbtn'])) {

    $nombre = $_POST['nombre'];
    $contraseña = $_POST['contraseña'];

    // Comprobar que los campos no estan vacios
    if (!empty($nombre) && !empty($contraseña)) {

        // Leer los usuarios del fichero
        $usuarios = file("usuarios.dat");

        $contador = 0;

        // Recorrer todos los usuarios
        for ($i = 0; $i < count($usuarios); $i++) {

            $datos = explode(";", $usuarios[$i]);

            if ($datos[0] == $nombre) {
                $contador++;
            }
        }

        // Comprobar si el usuario existe
        if ($contador > 0) {

            echo "<p style='color: red;'>El usuario ya existe</p>";
        } else {

            $fichero = fopen("usuarios.dat", "a");

            fwrite($fichero, $nombre . ";" . $contraseña . "\n");

            fclose($fichero);

            header("Location: login.php");
            exit();
        }
    } else {

        echo "<p style='color: red;'>Debes rellenar todos los campos</p>";
    }
}

?>