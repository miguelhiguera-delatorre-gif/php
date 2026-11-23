
    <?php
    session_start();

    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
        $_SESSION['p1'] = [];
    }

    if (isset($_POST['boton'])) {
        $_SESSION['carrito'] = [];
    }

    if (isset($_POST['p1'])) {
        $_SESSION['carrito'][] = "Cerdo minecraft";
        $_SESSION['p1'][] = "Cerdo minecraft";
    }

    if (isset($_POST['p2'])) {
        $_SESSION['carrito'][] = "Caña minecraft";
    }

    if (isset($_POST['p3'])) {
        $_SESSION['carrito'][] = "Arbol minecraft";
    }


    if (isset($_POST['be1'])) {
            $_SESSION['p1'] = [];
    }


    //ELIMINAR LOS PRODUCTOS 
        if (isset($_POST['be1'])) {
        foreach ($_SESSION['carrito'] as $clave => $producto) {
            //Como la clave nos dice la posición , la utilizamos para elimiinar
            if ($producto == "Cerdo minecraft") {
                unset($_SESSION['carrito'][$clave]);
                break;
            }
        }
    }

    if (isset($_POST['be2'])) {
        foreach ($_SESSION['carrito'] as $clave => $producto) {
            if ($producto == "Caña minecraft") {
                unset($_SESSION['carrito'][$clave]);
                break;
            }
        }
    }

        if (isset($_POST['be3'])) {
            foreach ($_SESSION['carrito'] as $clave => $producto) {
                if ($producto == "Arbol minecraft") {
                    unset($_SESSION['carrito'][$clave]);
                    break;
                }
            }
        }
    // CONTAR PRODUCTOS
    $contadorp1 = 0;
    $contadorp2 = 0;
    $contadorp3 = 0;

    foreach ($_SESSION['carrito'] as $producto) {

        if ($producto == "Cerdo minecraft") {
            $contadorp1++;
        }

        if ($producto == "Caña minecraft") {
            $contadorp2++;
        }

        if ($producto == "Arbol minecraft") {
            $contadorp3++;
        }
    }
    ?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ejercicio6</title>
        <style>
            body {
                background-color: lightblue;
            }

            h1 {
                background-color: coral;
                text-align: center;
                font-family: sans-serif;
            }

            .contenedor {
                display: flex;
                gap: 70px;
            }

            .productos,
            .carrito {
                border: 2px solid black;
                padding: 15px;
                width: 45%;
            }

            p {
                color: gray;
                font-family: 'Courier New', Courier, monospace;
                font-weight: bold;
            }

            img {
                border: 2px solid black;
        
                border-radius: 10px;
            }

            button {
                color: coral;
                padding: 5px;
                font-weight: bold;
                border: 1px solid black;
                border-radius: 4px;
            }

        </style>
    </head>

    <body>
        <h1>Ejercicio5</h1>
        <div class="contenedor">
            <div class="productos">
                <h2>Productos</h2>
                <!-- PRODUCTO 1 -->
                <img src="../img/minecraft.png" width="250px"><br>
                Cerdo minecraft<br>
                Precio: 2€<br>
                <form method="post"><button type="submit" name="p1">Comprar</button></form><br>

                <!-- PRODUCTO 2 -->
                <img src="../img/caña.jpg" width="250px"><br>
                Caña minecraft<br>
                Precio: 4€<br>
                <form method="post"><button type="submit" name="p2">Comprar</button></form><br>

                <!-- PRODUCTO 3 -->
                <img src="../img/arbol.jpg" width="250px"><br>
                Arbol minecraft<br>
                Precio: 12€<br>
                <form method="post"><button type="submit" name="p3">Comprar</button></form><br>
            </div>

            <div class="carrito">
                <h2>Carrito</h2>
                <?php

                if ($contadorp1 > 0) {
                    echo " <img src='../img/minecraft.png' width='100px'><br> ";
                    echo "Cerdo minecraft<br>";
                    echo "Precio: 2€<br>";
                    echo "Unidades: " . $contadorp1 . "<br>";

                    //Ver detalles
                    echo"<form method='post' action='detalle.php' >";
                        echo "<button type='submit' name='detalle1'>Ver detalle</button>";
                    echo"</form>";

                    //Eliminar
                    echo"<form method='post'>";
                        echo "<button type='submit' name='be1'>Eliminar producto 1</button>";
                    echo"</form>";

                    echo"<hr>";
                }

                if ($contadorp2 > 0) {
                    echo " <img src='../img/caña.jpg' width='100px'><br> ";
                    echo "Caña minecraft<br>";
                    echo "Precio: 4€<br>";
                    echo "Unidades: " . $contadorp2 . "<br>";

                    //Ver detalles
                    echo"<form method='post' action='detalle.php' >";
                        echo "<button type='submit' name='detalle2'>Ver detalle</button>";
                    echo"</form>";

                    //Eliminar
                    echo"<form method='post'>";
                        echo "<button type='submit' name='be1'>Eliminar producto 1</button>";
                    echo"</form>";

                    echo"<hr>";
                }

                if ($contadorp3 > 0) {
                    echo " <img src='../img/arbol.jpg' width='100px'><br> ";
                    echo "Arbol minecraft<br>";
                    echo "Precio: 12€<br>";
                    echo "Unidades: " . $contadorp3 . "<br>";

                    //Ver detalles
                    echo"<form method='post' action='detalle.php' >";
                        echo "<button type='submit' name='detalle3'>Ver detalle</button>";
                    echo"</form>";

                    //Eliminar
                    echo"<form method='post'>";
                        echo "<button type='submit' name='be1'>Eliminar producto 1</button>";
                    echo"</form>";

                    echo"<hr>";
                }

                // CALCULAR TOTAL
            
                $total = (2 * $contadorp1) + (4 * $contadorp2) + (12 * $contadorp3);

                echo "<p>";
                echo "Total: " . $total . " €";
                echo "</p>";

                ?>

                
                <!-- VACIAR CARRITO -->
                <form method="post">
                    <button type="submit" name="boton">Vaciar carrito</button>
                </form>

                <br><br><br>

            </div>

        </div>

    </body>

    </html>
