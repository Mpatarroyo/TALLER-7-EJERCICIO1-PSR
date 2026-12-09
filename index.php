<?php

use Views\VistaCita;
use Controllers\UsuarioController;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . '.php';
    $path = __DIR__ . '/src/' . $path;
    require $path;
});

$vista = new VistaCita();
$controller = new UsuarioController($vista);

$controller->informacion();