<?php
session_start();

// Destruyo la sesion
session_destroy();

// Mando al usuario al login
header("Location: login.php");
exit();
?>
