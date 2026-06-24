<?php

class Aluno {
    private $nome;
    private $curso;
    private $nota1;
    private $nota2;
    private $nota3;

    public function __construct($nome, $curso, $nota1, $nota2, $nota3) {
        $this->nome = $nome;
        $this->curso = $curso;
        $this->nota1 = $nota1;
        $this->nota2 = $nota2;
        $this->nota3 = $nota3;
    }

    public function calcularMedia() {
        return ($this->nota1 + $this->nota2 + $this->nota3) / 3;
    }

    public function exibirAprovado(){
        $nota = $this->calcularMedia();
        if ($nota >= 7) {
            echo "Aprovado";
        } else {
            echo "Reprovado";
        }
    }


}
