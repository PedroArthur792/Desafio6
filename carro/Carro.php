<?php
class Carro{
    private $modelo;
    private $combustivel;
    private $tanque;
    private $consumo;

    public function __construct($modelo, $combustivel, $tanque, $consumo){
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->tanque = $tanque;
        $this->consumo = $consumo;
    }

    public function calcularAutonomia(){
        $autonomia = $this->tanque * $this->consumo;
        return $autonomia;
    }
    public function calcularCusto(){
        if($this->combustivel == "Gasolina"){
            $custo = $this->tanque * 5.50;

        }
        return $custo;
    }
    public function calcularRevisão($kmsRodados){
        // Intervalo padrão para revisão (quilômetros)
        $limiteRevisao = 10000;

        // Normaliza entrada
        $kms = (int) $kmsRodados;
        if($kms < 0){
            $kms = 0;
        }

        // Retorna true se a quilometragem atingiu ou ultrapassou o limite
        return $kms >= $limiteRevisao;
    }



}
?>