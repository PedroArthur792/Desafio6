<?php
class Pedido
{
    private $quantidade;
    private $cliente;
    private $valor;
    private $nome;
    public function __construct($quantidade, $cliente, $valor, $nome)
    {
        $this->quantidade = $quantidade;
        $this->cliente = $cliente;
        $this->valor = $valor;
        $this->nome = $nome;
    }

    public function calcular(){
       $totalBruto= $this->valor*$this->quantidade;
    if($this->cliente == "VIP"){
        $totalLiquido = ($totalBruto + ($totalBruto * 0.1)) - ($totalBruto * 0.08);
    }else{
        $totalLiquido = $totalBruto + ($totalBruto * 0.08);
    }
    return $totalLiquido;
    }

    public function exibirDetalhes(){
        return "Produto: " . htmlspecialchars($this->nome) . "<br>" .
               "Quantidade: " . $this->quantidade . "<br>" .
               "Valor Unitário: R$ " . number_format($this->valor, 2) . "<br>" .
               "Cliente: " . $this->cliente;
    }
}
?>