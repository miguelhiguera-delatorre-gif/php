<?php

class Cubo {
    private $capacidad;
    private $contenido;

    public function __construct($capacidad, $contenido) {
    $this->capacidad = $capacidad;
    $this->contenido = $contenido;
    }

    //GETTERS
    public function getCapacidad() {
        return $this->capacidad;
    }

    public function getContenido() {
        return $this->contenido;
    }

    //METODOS
    public function verter($cuboDestino) {
    $espacioLibre = $cuboDestino->capacidad - $cuboDestino->contenido;
    $cantidad = 0;
    
    if ($this->contenido <= $espacioLibre) {
        $cantidad = $this->contenido;
    } else {
        $cantidad = $espacioLibre;
    }

    $this->contenido -= $cantidad;
    $cuboDestino->contenido += $cantidad;
    }
}


?>