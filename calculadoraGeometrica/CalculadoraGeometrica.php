<?php
class CalculadoraGeometrica {
    private $figura;
    private $valor1;
    private $valor2;

    public function __construct($figura, $valor1, $valor2 = 0) {
        $this->figura = $figura;
        $this->valor1 = $valor1;
        $this->valor2 = $valor2;
    }

    public function getTipoFigura() {
        return $this->figura;
    }

    public function calcularArea() {
        switch ($this->figura) {
            case 'Quadrado':
                return $this->valor1 * $this->valor1;
            case 'Retângulo':
            case 'Retangulo':
                return $this->valor1 * $this->valor2;
            case 'Círculo':
            case 'Circulo':
                return pi() * ($this->valor1 * $this->valor1);
            default:
                return 0;
        }
    }

    public function getAreaFormatada() {
        return number_format($this->calcularArea(), 2, ',', '.');
    }
}
