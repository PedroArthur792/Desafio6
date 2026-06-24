<?php

class Produto {
    private $nome;
    private $preco;
    private $quantidade;

    public function __construct($nome, $preco, $quantidade) {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->quantidade = $quantidade;
    }

    public function setQuantidade($quantidade) {
        $this->quantidade = $quantidade;
    }

    public function calcularTotal() {
        return $this->preco * $this->quantidade;
    }

    public function subtrairEstoque($quantidade) {
        if ($quantidade <= $this->quantidade) {
           $this->setQuantidade($this->quantidade -= $quantidade) ;
           return "quantidade subtraída. Estoque atual: " . $this->quantidade;
        }else {
            return "Quantidade insuficiente em estoque.";
        }
    }

    public function adicionarEstoque($quantidade) {
        $this->setQuantidade($this->quantidade += $quantidade);
        return "quantidade adicionada. Estoque atual: " . $this->quantidade;
     }

    public function getNome() {
        return $this->nome;
    }

    public function getPreco() {
        return $this->preco;
    }

    public function getQuantidade() {
        return $this->quantidade;
    }

}
?>