<?php
    session_start();

    if (!isset($_SESSION['numeros'])) {
        $_SESSION['numeros'] = [];
    }

    if (isset($_POST['numero'])) {

    $numero = $_POST['numero'];

    if ($numero >= 0) {
        $_SESSION['numeros'][] = $numero;
    } else {
        echo "Muchas gracias, el programa ha terminado";
        session_destroy();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio3</title>
    <style>button{
        background-color: red;
    }

    </style>
</head>

<body>
    <!-- Escribe un programa que permita ir introduciendo una serie indeterminada
        de números mientras su suma no
        supere el valor 10000. Cuando esto último ocurra, se debe mostrar el total acumulado, 
        el contador de los
        números introducidos y la media. Utiliza sesiones. -->
    <h3>Pare al llegar a mil</h3>
    <form method="post">
        <input type="number" name="numero" required><br>
        <input type="submit" value="Enviar"><br>
    </form>


    <?php 
        $suma = 0;
        $contador = 0;
        
        foreach ($_SESSION['numeros'] as $numero) {
            echo $numero." ";
            $suma += $numero;
            $contador++;
            if($suma<1000){
                echo"Suma actual= " .$suma;
                echo"<br>";
            }
            if($suma>=1000){
                echo "<br>";
                echo "Has alcanzado el maximo de numeros que puedes introducir";
                echo "<br>";
                echo "La suma total de todos es de: ". $suma;
                echo "<br>";
                echo "Has introducido ".$contador. " numeros";
                echo "<br>";
                echo "La media es: ".round($suma/$contador,2);
                echo "<br>";
                if (isset($_POST['numero'])) {
                 session_destroy();
                }
            }
        }
    ?>




    <!-- VACIAR ARRAY -->

    <br><br><br><br>
    <form method="post">
            <button type="submit" name="boton">Vaciar array</button>
    </form>

        <br><br><br>
        <?php
        if (isset($_POST['boton'])) {
            $_SESSION['numeros'] = [];
        }
        ?>
</body>

</html>