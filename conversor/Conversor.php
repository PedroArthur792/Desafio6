<?php
class Conversor {
    private $valor;
    private $moedaOrigem;
    private $moedaDestino;

    public function __construct($valor, $moedaOrigem, $moedaDestino) {
        $this->valor = $valor;
        $this->moedaOrigem = $moedaOrigem;
        $this->moedaDestino = $moedaDestino;
    }

    public function converter() {
        if ($this->moedaOrigem === 'USD' && $this->moedaDestino === 'BRL') {
            return $this->valor * 5.50; // Exemplo de taxa de conversão
        } elseif ($this->moedaOrigem === 'BRL' && $this->moedaDestino === 'USD') {
            return $this->valor / 5.50; // Exemplo de taxa de conversão
        } elseif ($this->moedaOrigem === 'EUR' && $this->moedaDestino === 'BRL') {
            return $this->valor * 6.20; // Exemplo de taxa de conversão
        } elseif ($this->moedaOrigem === 'BRL' && $this->moedaDestino === 'EUR') {
            return $this->valor / 6.20; // Exemplo de taxa de conversão
        } else {
            throw new Exception("Conversão não suportada.");
        }
    }
}?>