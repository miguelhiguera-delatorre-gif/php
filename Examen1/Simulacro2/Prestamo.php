<?php
class Prestamo{
    //ATRIBUTOS
    private $usuario;
    private $material;
    private $fecha;
    private $turno;
    private $coste;
    private $creacion;

    //ATRIBUTOS ESTATICOS
    public static $ultimoMaterial;
    public static $momentoUltimo;


    //CONSTRUCTOR
    public function __construct($usuario, $material, $fecha, $turno) {

    $this->usuario = $usuario;
    $this->material = $material;
    $this->fecha = $fecha;
    $this->turno = $turno;
    $this->creacion = time();
     
    //con self ultima guardo el atributo en el atributo estatico de la clase
    self::$ultimoMaterial = $this->material;
    self::$momentoUltimo = $this->creacion;
    }


    //METODOS
    //que asigne el precio según el material:
    //para acceder a ese precio y verlo utilizamos el getter de precio
    public function calcularCoste() {

        if ($this->material == "Cámara réflex") {
            $this->coste = 18;
        } else if ($this->material == "Micrófono inalámbrico") {
            $this->coste = 7;
        } else if ($this->material == "Proyector portátil") {
            $this->coste = 14;
        }else {
        $this->coste = 0;
        }

    }

    //GETTERS
    public function getUsuario() {
        return $this->usuario;
    }
    public function getMaterial() {
        return $this->material;
    }
    public function getFecha() {
        return $this->fecha;
    }
    public function getTurno() {
        return $this->turno;
    }
    public function getCoste() {
        return $this->coste;
    }
    public function getCreacion() {
        return $this->creacion;
    }
}
?>