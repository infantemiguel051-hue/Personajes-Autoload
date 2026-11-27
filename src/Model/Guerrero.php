<?php

namespace Model;

use Model\Personaje;

class Guerrero extends Personaje {
    private string $espada;
    
    public function __construct(int $cantidadVida, int $ataque, int $defensa, string $espada)
    {
        parent::__construct("Mago", $cantidadVida, $ataque, $defensa);
        $this->espada = $espada; 
    }

    public function getEspada(){
        return $this->espada; 
    }

    public function setEspada(string $espada){
        $this->espada = $espada; 
    }

    public function mostrarInfo()
    {
        return parent::mostrarInfo() . " | Espada: {$this->espada}";
    }
}