<?php

use Controller\PersonajeController;
use View\VistaPersonaje;

spl_autoload_register(function(string $class) {
$rutaArchivo = str_replace("\\", "/", $class). '.php';
$rutaArchivo = 'src/' . $rutaArchivo;
require $rutaArchivo;
});

$vista = new VistaPersonaje();
$controller = new PersonajeController($vista);

$controller->datos();