<?php
    class Empleado{
        private $nombre;
        private $sueldo;

        public function __construct($nom, $sue){
            $this->nombre = $nom;
            $this->sueldo = $sue;
        }

        public function asigna(string $nombre, float $sueldo){
            if($nombre == $this->nombre){
                $this->sueldo = $sueldo;
            }
        }

        public function pagarImpuestos(){
            if($this->sueldo > 3000){
                echo "Debe pagar impuestos";
            }
        }

        public function aumentarSueldo(){
            $this->sueldo += 100;
        }

        public function getNombre(){
            return $this->nombre;
        }

        public function getSueldo(){
            return $this->sueldo;
        }
    }
?>
