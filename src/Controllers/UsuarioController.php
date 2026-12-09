<?php

namespace Controllers;

use Models\Cita;
use Views\VistaCita;

class UsuarioController
{
    private $vista;

    public function  __construct(VistaCita $vista)
    {
        $this->vista = $vista;
    }

    public function informacion()
    {
        $this->vista->mostrarTitulo("Información general de la cita médica");
        $citas = array(
            new Cita(1, 2, 40000),
            new Cita(2, 5, 20000),

        );

        foreach ($citas as $cita) {
            $cita->calcularValorFinal();
            $this->vista->mostrarCita($cita);
        }
    }
}
