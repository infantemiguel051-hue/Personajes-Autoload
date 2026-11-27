<?php

namespace Model;

class Personaje {
    private string $nombre;
    private int $cantidadVida;
    private int $ataque;
    private int $defensa; 

    public function __construct(string $nombre, int $cantidadVida, int $ataque, int $defensa)
    {
        $this->nombre = $nombre;
        $this->cantidadVida = $cantidadVida;
        $this->ataque = $ataque;
        $this->defensa = $defensa;
    }

    public function getNombre(){
        return $this->nombre;
    }

    public function getCantidadVida(){
        return $this->cantidadVida;
    }

    public function getAtaque(){
        return $this->ataque;
    }

    public function getDefensa(){
        return $this->defensa;
    }

    public function setNombre(string $nombre){
        $this->nombre = $nombre;
    }

    public function setCantidadVida(int $cantidadVida){
        $this->cantidadVida = $cantidadVida;
    }
    
    public function setAtaque(int $ataque){
        $this->ataque = $ataque;
    }
    
    public function setDefensa(int $defensa){
        $this->defensa = $defensa;
    }
    
    public function mostrarInfo(){
        return "Nombre: {$this->nombre} | Cantidad de vidas: {$this->cantidadVida} | Ataque: {$this->ataque} | Defensa: {$this->defensa}";
    }
} 