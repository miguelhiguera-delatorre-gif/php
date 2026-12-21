<?php
session_start();

//Importamos la funcion de leer fichero
require_once "leerFichero.php";

$fecha = date("d-m-Y");


if (!isset($_SESSION["mascotas"])) {
    $_SESSION["mascotas"] = [];
}

//Pulso el fichero y guardo los datos en el array de sesión
if (isset($_POST["btn"])) {

    $nombreMascota = $_POST["name"];
    $tipoMascota = $_POST["type"];
    $edadMascota = $_POST["age"];

    //Ya tenemos todos los valores de la mascota y lo tenemos que añadir a un array de sesion clave-valor
    $_SESSION["mascotas"][$nombreMascota] = [
        "tipoMascota" => $tipoMascota,
        "edadMascota" => $edadMascota
    ];
}

if (isset($_POST["btnDelete"])) {
    $_SESSION["mascotas"] = [];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio1</title>
    <style>
        form {
            border: 1px solid black;
            background-color: azure;
            padding: 20px;
            width: fit-content;
        }

        .hola {
            background-color: white;
            border: none;

            button {
                border: 1px solid black;
                padding: 10px;
                background-color: lightblue;
            }
        }
    </style>
</head>

<body>
    <h3>Formulario añadir mascotas</h3>
    Dia actual: <?php echo $fecha; ?><br><br>

    <!-- FORMULARIO -->
    <form method="post">
        Nombre:<input type="text" name="name"><br>
        Tipo/Raza:<input type="text" name="type"><br>
        Edad:<input type="number" name="age"><br><br>
        <button type="submit" name="btn">Enviar</button>
        <button type="submit" name="btnDelete">Borrar tabla</button>

    </form>

    <br><br>


    <!-- MOSTRAMOS LOS ANIMALES EN LA TABLA -->
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Tipo/raza</th>
            <th>Edad</th>
        </tr>
        <?php
        foreach ($_SESSION["mascotas"] as $nombre => $datos) {
            echo "<tr>";
            echo "<td>" . $nombre . "</td>";
            echo "<td>" . $datos["tipoMascota"] . "</td>";
            echo "<td>" . $datos["edadMascota"] . "</td>";
            echo "</tr>";
        }
        ?>
    </table>


    <br><br>
    <form method="post" class="hola">
        <button type="submit" name="btnGrabar">Grabar en fichero</button>
    </form>

    <br>
    <form method="post" class="hola">
    <button type="submit" name="btnVaciarFichero">Vaciar fichero</button>
    </form>
</body>
    <hr>
    
</html>


<!-- PARTE DE FICHERO -->
<?php
//VACIAR EL FICHERO
if (isset($_POST["btnVaciarFichero"])) {
    $archivo = fopen("mascotas.txt", "w");
    fclose($archivo);
}
//GRABAR EN EL FICHERO
if (isset($_POST["btnGrabar"])) {

    //Lo primero es abrir el fichero en modo de añadir
    $fichero = fopen("mascotas.txt", "a");
    //Comprobamos que no esta escrita la fecha 
    //Obtenemos el contenido del fichero
    $contenido = file_get_contents("mascotas.txt");

    //Usamos strpos que funciona asi (texto_donde_buscar, texto_que_buscar)
    //Si no existe la cabecera de la fecha la escribimos
    if(strpos($contenido,"#".$fecha."#") === false){

        fwrite($fichero,"#".$fecha."#\n");

        foreach ($_SESSION["mascotas"] as $nombre => $datos) {

            fwrite($fichero, $nombre."-".$datos["tipoMascota"]."-".$datos["edadMascota"]."\n");
       
        }
    }else{
        foreach ($_SESSION["mascotas"] as $nombre => $datos) {

            fwrite($fichero, $nombre."-".$datos["tipoMascota"]."-".$datos["edadMascota"]."\n");
       
         }
    }

    fclose($fichero);

    $_SESSION["mascotas"] = [];
    
    echo"<br>";
    

    echo"";
    leerFichero("mascotas.txt");

}
?>