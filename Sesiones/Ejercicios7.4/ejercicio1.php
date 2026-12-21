<?php
session_start();

if (!isset($_SESSION['colores'])) {
    $_SESSION['colores'] = [];
}

if(isset($_POST['btncolor'])){
    
    $rojo = rand(0, 255);
    $verde = rand(0, 255);
    $azul = rand(0, 255);

    $color = "rgb($rojo, $verde, $azul)";

    $_SESSION['colores'][] = $color;
}

foreach ($_SESSION['colores'] as $fruta) {
        echo htmlspecialchars($fruta) . "<br>";
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio1</title>
    <style>
    
        h1 {
            color: lightblue;
        }

        button {
            background-color: lightblue;
            border: 1px solid black;
            padding: 10px;
        }

        button:hover {
            background-color: aquamarine;
        }
    </style>
</head>

<body style="background-color: <?php echo isset($color) ? $color : 'black'; ?>">
    <h1>Generador de colores</h1>

    <form method="post">
        <button type="submit" name="btncolor">Añadir color</button>
    </form>
    <br>
    <form method="post" action="paleta.php">
        <button type="submit" name="btnpaleta">Ver paleta de colores</button>
    </form>

</body>

</html>