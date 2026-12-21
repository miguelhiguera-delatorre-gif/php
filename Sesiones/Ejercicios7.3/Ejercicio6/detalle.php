<?php
session_start();

if (isset($_POST['p1'])) {
    $_SESSION['carrito'][] = "Cerdo minecraft";
}

if (isset($_POST['p2'])) {
    $_SESSION['carrito'][] = "Caña minecraft";
}

if (isset($_POST['p3'])) {
    $_SESSION['carrito'][] = "Arbol minecraft";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles-Ejercicio6</title>
</head>
<style>
    body {
        background-color: lightblue;
        font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    }
</style>

<body>

    <?php
    if (isset($_POST['detalle1'])) {
        echo " <img src='../img/minecraft.png' width='250px'><br> ";
        echo "<br>";
        //Añadir
        echo "<form method='post' action='ejercicio6.php'>";
        echo "<button type='submit' name='p1'>Añadir al carrito</button>";
        echo "</form>";

        echo "<br>";
        echo "<h2>El cerdo</h2>";
        echo "Es una entidad cuadrúpeda autónoma cuya cinemática se rige por vectores de desplazamiento aleatorios y una notable resistencia a las perturbaciones del entorno. Su masa corporal, distribuida en prismas rectangulares de tonalidad rosácea, exhibe una propiedad de atracción gravitatoria selectiva hacia estímulos ópticos específicos, concretamente la zanahoria (Daucus carota). Cuando se le acopla una montura y se somete a este vector de atracción direccional, el organismo se transforma en un sistema de transporte terrestre de velocidad variable, demostrando que su trayectoria en el continuo espacio-tiempo puede ser manipulada mediante la proyección constante de un objetivo inalcanzable.";
        echo "<br><br>";
        echo "<a href='ejercicio6.php'>Volver</a>";
    }

    if (isset($_POST['detalle2'])) {
        echo " <img src='../img/caña.jpg' width='250px'><br> ";
        echo "<br>";
        //Añadir
        echo "<form method='post' action='ejercicio6.php'>";
        echo "<button type='submit' name='p1'>Añadir al carrito</button>";
        echo "</form>";

        echo "<br>";
        echo "<h2>La caña</h2>";
        echo "Constituye un instrumento mecánico compuesto por un vector rígido de madera articulado y un filamento elástico de tensión variable, diseñado para proyectar un proyectil flotante (boya) a través de una trayectoria parabólica. Al entrar en contacto con un medio fluido, el sistema entra en un estado de superposición de eventos probabilísticos: tras un intervalo temporal estocástico, las perturbaciones ondulatorias en la superficie indican la materialización instantánea de materia orgánica (ictiofauna), objetos manufacturados o residuos dimensionales. Asimismo, demuestra propiedades de interacción cinética universal al adherirse a entidades móviles en el espacio tridimensional, permitiendo transferir un impulso de tracción inverso que altera su momento lineal y las atrae hacia el observador.";
        echo "<br><br>";
        echo "<a href='ejercicio6.php'>Volver</a>";
    }

    if (isset($_POST['detalle3'])) {
        echo " <img src='../img/arbol.jpg' width='250px'><br> ";
        echo "<br>";
        //Añadir
        echo "<form method='post' action='ejercicio6.php'>";
        echo "<button type='submit' name='p1'>Añadir al carrito</button>";
        echo "</form>";

        echo "<br>";
        echo "<h2>El árbol</h2>";
        echo "Constituye una singularidad biológica de geometría euclidiana estricta, compuesta por un eje vertical de bloques de madera axialmente alineados y coronado por una matriz tridimensional de nodos foliares. Su presencia desafía las leyes clásicas de la estática gravitacional: al extraer la base de su tronco, los segmentos superiores mantienen su posición en el espacio-tiempo sin experimentar aceleración descendente, comportándose como sistemas inerciales aislados de la gravedad local. Asimismo, al desintegrarse su masa foliar, el sistema libera partículas elementales —brotes y manzanas— que obedecen a probabilidades cuánticas predeterminadas para perpetuar el ciclo de la materia orgánica en el bioma.";
        echo "<br><br>";
        echo "<a href='ejercicio6.php'>Volver</a>";
    }
    ?>
</body>

</html>