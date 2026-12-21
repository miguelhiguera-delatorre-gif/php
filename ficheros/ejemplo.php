<?php
// Leemos la primera línea de fichero.txt
// fichero.txt tienen que estar en la misma carpeta que el fichero php
// fichero.txt es un archivo de texto normal creado con notepad, por ejemplo.
$fp = fopen("fichero.txt", "r");
$linea = fgets($fp);
fclose($fp);
?>
<!-- Ahora bien, con esto sólo leeremos la primera línea del fichero de texto, si quisiéramos leer línea a línea
hasta el final necesitaríamos el uso de un bucle while, por ejemplo. -->
<?php
// Iremos leyendo línea a línea del fichero.txt hasta llegar al fin (feof($fp))
// fichero.txt tienen que estar en la misma carpeta que el fichero php
// fichero.txt es un archivo de texto normal creado con notepad, por ejemplo.
$fp = fopen("fichero.txt", "r");
while(!feof($fp)) {
 $linea = fgets($fp);
echo $linea . "<br />";
}
fclose($fp);
?>