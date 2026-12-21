<?php
class Nota{
    // Atributos 
    // titulo y texto (obligatorios)
    // creacion (automaticos)
    //ultima y fecha (atributos de clase)

    private $titulo;
    private $texto;
    private $creacion;

    // Static significa que podemos acceder a ellos sin crear un objeto
    // Los atributos normales pertenecen a cada objeto
    public static $ultima;
    public static $fecha;


    // CONSTRUCTOR
    // time() devuelve la fecha y hora actual en formato timestamp (un número entero).
    // $this->creacion guarda ese número en el objeto.
    // cada vez que creo una nota, tendrá automáticamente su propia fecha de creación.

    public function __construct($titulo, $texto) {

    $this->titulo = $titulo;
    $this->texto = $texto;
    $this->creacion = time();
     
    //con self ultima guardo el atributo en el atributo estatico de la clase
    self::$ultima = $this->titulo;
    self::$fecha = $this->creacion;
    }

    // GETTERS, NO NECESITO PARA LOS STATIC porque puedo acceder directamente a ellos 
    public function getTitulo() {
    return $this->titulo;
    }

    public function getTexto() {
        return $this->texto;
    }

    public function getCreacion() {
        return $this->creacion;
    }
}

    
?>