<?php
require_once 'Cubo.php';
session_start();

if (!isset($_SESSION['cubos'])) {
    $_SESSION['cubos'] = [];
}

// crear cubo
if (isset($_POST['crear'])) {
    $capacidad = $_POST['capacidad'];
    $contenido = $_POST['contenido'];

    $cubo = new Cubo($capacidad, $contenido);

    $_SESSION['cubos'][] = $cubo;
}

// verter contenido
if (isset($_POST['verter'])) {
    $origen = $_POST['origen'];
    $destino = $_POST['destino'];

    if ($origen != $destino) {
        $_SESSION['cubos'][$origen]->verter($_SESSION['cubos'][$destino]);
    }
}

if (isset($_POST['btneliminar'])) {
    $_SESSION['cubos'] = [];
}
?>

<h2>Crear cubo</h2>

<form method="POST">
    Capacidad:
    <input type="number" name="capacidad" min="0" required>

    Contenido:
    <input type="number" name="contenido" min="0" required>

    <input type="submit" name="crear" value="Crear cubo">
</form>

<h2>Cubos creados</h2>

<table border="1">
    <tr>
        <th>Cubo</th>
        <th>Capacidad (litros)</th>
        <th>Contenido (litros)</th>
    </tr>

    <?php
    foreach ($_SESSION['cubos'] as $indice => $cubo) {
        echo "<tr>";
        echo "<td>Cubo " . ($indice + 1) . "</td>";
        echo "<td>" . $cubo->getCapacidad() . "</td>";
        echo "<td>" . $cubo->getContenido() . "</td>";
        echo "</tr>";
    }
    ?>
</table>
<form method="POST">
    <button type="submit" name="btneliminar">Eliminar cubos</button>
</form>

<h2>Verter contenido</h2>

<form method="POST">

    Cubo origen:
    <select name="origen">
        <?php
        foreach ($_SESSION['cubos'] as $indice => $cubo) {
            echo "<option value='$indice'>Cubo " . ($indice + 1) . "</option>";
        }
        ?>
    </select>

    Cubo destino:
    <select name="destino">
        <?php
        foreach ($_SESSION['cubos'] as $indice => $cubo) {
            echo "<option value='$indice'>Cubo " . ($indice + 1) . "</option>";
        }
        ?>
    </select>

    <input type="submit" name="verter" value="Verter">
</form>
