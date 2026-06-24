<?php
class Viagem{
    private $distancia;
    private $origem;
    private $destino;
    private $tempo;
    private $tipo;
    private $consumo;

public function __construct($distancia, $origem, $destino, $tempo, $tipo, $consumo){
    $this->distancia = $distancia;
    $this->origem = $origem;
    $this->destino = $destino;
    $this->tempo = $tempo;
    $this->tipo = $tipo;
    $this->consumo = $consumo; 
}
public function calcularVelocidadeMedia(){
    $velocidadeMedia = $this->distancia / $this->tempo;
    return $velocidadeMedia; 
}
public function consumoCombustivel(){
    $consumoTotal = $this->distancia / $this->consumo;
    return $consumoTotal; 
}
public function calcularCustoViagem($precoCombustivel){
    $custoTotal = $this->consumoCombustivel() * $precoCombustivel;
    return $custoTotal; 
}

}
?>