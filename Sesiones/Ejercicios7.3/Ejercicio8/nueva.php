<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio8-Añadir</title>
</head>
<body>

<form method="post">
    <input type="text" name="palabra" placeholder="Palabra en inglés">
    <input type="text" name="traduccion" placeholder="Traducción">
    <button type="submit" name="anadir">Añadir</button>
</form>

<?php  
if (isset($_POST['anadir'])) {

    $palabra = $_POST['palabra'];
    $traduccion = $_POST['traduccion'];

    $_SESSION['diccionario'][$palabra] = $traduccion;

    header("Location: administrar.php");
    exit;
}

?>
</body>
</html>