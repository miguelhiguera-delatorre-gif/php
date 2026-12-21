<?php 
class Reserva{

//ATRIBUTOS
private $usuario;
private $instalacion;
private $dia;
private $hora;
private $precio;
private $creacion;

//ATRIBUTOS STATIC
public static $ultima;
public static $fecha;

//CONSTRUCTOR
 public function __construct($usuario, $instalacion, $dia, $hora) {

    $this->usuario = $usuario;
    $this->instalacion = $instalacion;
    $this->dia = $dia;
    $this->hora = $hora;
    $this->creacion = time();
     
    //con self ultima guardo el atributo en el atributo estatico de la clase
    self::$ultima = $this->instalacion;
    self::$fecha = $this->creacion;
}

// GETTERS
    public function getUsuario() {
    return $this->usuario;
    }

    public function getInstalacion() {
        return $this->instalacion;
    }

    public function getDia() {
        return $this->dia;
    }

    public function getHora() {
    return $this->hora;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getCreacion() {
        return $this->creacion;
    }


//METODOS
//el metodo ve la intalacion y le asigna a precio el valor 
//para acceder a ese precio y verlo utilizamos el getter de precio
public function calcularPrecio() {

    if ($this->instalacion == "Padel") {
        $this->precio = 12;
    } else if ($this->instalacion == "Tenis") {
        $this->precio = 10;
    } else if ($this->instalacion == "Futbol") {
        $this->precio = 25;
    }else {
    $this->precio = 0;
    }

}

}
?>