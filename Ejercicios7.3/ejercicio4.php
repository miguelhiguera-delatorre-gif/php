<?php 
    session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio4-Login</title>
</head>

<body>

    <?php
        if (isset( $_REQUEST['user'])) {
            $_SESSION['user']= $_REQUEST['user'];
        }
        
        if (!isset( $_SESSION['user'])) {
        
    ?>
        <h3>IDENTÍQUESE</h3>
        <form action="" method="post">
            Usuario: <input type="text" name="user">
            <input type="submit" value="Aceptar">
        </form>
    <?php
        }else {
    ?>
    <h3>Bienvenido a su página personal,
        <?= $_SESSION['user']?>
    </h3>
    
    <form action="" method="post">
        <input type="submit" value="Cerrar Sesión" name="cerrar">
    </form>
    
    <?php if(isset($_POST['cerrar'])){
            session_destroy();
        }
        
        } //Cierro el else antiguo, que muestra la pagina
        
        ?>
    </html>
</body>