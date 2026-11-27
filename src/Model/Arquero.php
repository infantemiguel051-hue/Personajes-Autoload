<?php

namespace Model;

use Model\Personaje;

class Arquero extends Personaje {
    private string $arco;
    
    public function __construct(int $cantidadVida, int $ataque, int $defensa, string $arco)
    {
        parent::__construct("Arquero", $cantidadVida, $ataque, $defensa);
        $this->arco = $arco; 
    }

    public function getArco(){
        return $this->arco; 
    }

    public function setArco(string $arco){
        $this->arco = $arco; 
    }

    public function mostrarInfo()
    {
        return parent::mostrarInfo() . " | Arco: {$this->arco}";
    }
}