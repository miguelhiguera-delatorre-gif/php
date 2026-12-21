<?php
// Este logout es distinto porque al cerrar sesion solo eliminamos el usuario conectado
// Los prestamos se mantienen guardados en la sesion

session_start();

// Elimino el usuario de la sesion
unset($_SESSION['alumno']);

// Mando al usuario al login
header("Location: login.php");
exit();
?>