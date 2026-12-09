<?php

namespace Models;

class Cita
{

    private $numero;
    private $tipo;
    private $tarifa;
    private $valorFinal = 0;


    public function __construct(int $numero, int $tipo, float $tarifa, float $valorFinal = 0)
    {

        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->tarifa = $tarifa;
        $this->valorFinal = $valorFinal;
    }

    public function getNumero()
    {
        return $this->numero;
    }

    public function getTipo()
    {
        if ($this->tipo == 1 || $this->tipo == 2 || $this->tipo == 3) {
            return "General";
        }

        if ($this->tipo == 4 || $this->tipo == 5) {
            return "Especialista";
        }
    }


    public function getTarifa()
    {
        return $this->tarifa;
    }

    public function getValorFinal()
    {
        return $this->valorFinal;
    }

    public function setNumero(int $numero)
    {
        $this->numero = $numero;
    }

    public function setTipo(int $tipo)
    {
        $this->tipo = $tipo;
    }
    public function setTarifa(float $tarifa)
    {
        $this->tarifa = $tarifa;
    }

    public function calcularValorFinal(): void
    {
        if ($this->tipo == 1 || $this->tipo == 2 || $this->tipo == 3) {
            $this->valorFinal = $this->tarifa * 1.5;
        } elseif ($this->tipo == 4 || $this->tipo == 5) {
            $this->valorFinal = $this->tarifa * 0.5;
        } 
    }

    public function mostrarInfo()
    {
        return "El número de la cita: {$this->numero} Esta cita es de tipo: {$this->getTipo()} Su tarifa normal es: {$this->tarifa} Queda con un valor final de {$this->valorFinal}";
    }
}
