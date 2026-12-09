<?php

namespace Views;
use Models\Cita;

class VistaCita{
public function mostrarCita(Cita $cita){
    echo $cita->mostrarInfo(). "<br>";
}


public function mostrarTitulo($titulo){
        echo PHP_EOL . "=== {$titulo} ===" . "<br>";
    }

}