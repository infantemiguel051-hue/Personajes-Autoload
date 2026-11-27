<?php

namespace Model;

use Model\Personaje;

class Mago extends Personaje {
    private string $poderMagico;
    
    public function __construct(int $cantidadVida, int $ataque, int $defensa, string $poderMagico)
    {
        parent::__construct("Guerrero", $cantidadVida, $ataque, $defensa);
        $this->poderMagico = $poderMagico; 
    }

    public function getPoderMagico(){
        return $this->poderMagico; 
    }

    public function setPoderMagico(string $poderMagico){
        $this->poderMagico = $poderMagico; 
    }

    public function mostrarInfo()
    {
        return parent::mostrarInfo() . " | Poder Magico: {$this->poderMagico}";
    }
} 