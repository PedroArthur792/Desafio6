<?php
class Calculadora {
    private $valorCompra;
    private $parcelas;
    private $jurosMensal;

    public function __construct($valorCompra, $parcelas, $jurosMensal) {
        $this->valorCompra = $valorCompra;
        $this->parcelas = $parcelas;
        $this->jurosMensal = $jurosMensal;
    }

    public function calcularParcela() {
        return $this->valorCompra * pow(1 + $this->jurosMensal, $this->parcelas);
    }

    public function calcularTotal() {
        return $this->calcularParcela() * $this->parcelas;
    }

    public function calcularJurosPagos() {
        return $this->calcularTotal() - $this->valorCompra;
    }

    public function getValorCompra() {
        return $this->valorCompra;
    }

    public function getParcelas() {
        return $this->parcelas;
    }

    public function getJurosMensal() {
        return $this->jurosMensal;
    }
}
?>