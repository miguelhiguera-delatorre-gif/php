<?php

$color = "white";

if (isset($_COOKIE['color'])) {
    $color = $_COOKIE['color'];
}

if (isset($_POST['color'])) {
    $color = $_POST['color'];

    setcookie("color", $color, time() + 3600);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Color de fondo</title>
</head>

<body style="background-color: <?php echo $color; ?>;">

    <h1>Mi página</h1>
    <p>Esta página guarda el color de fondo en una cookie.</p>

    <form method="post">
        <label>Elige un color:</label>

        <input type="color" name="color">

        <button type="submit">Cambiar color</button>
    </form>

</body>
</html>
