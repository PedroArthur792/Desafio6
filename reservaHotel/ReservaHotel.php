<?php
class ReservaHotel {
    private $nomeHospede;
    private $noites;
    private $tipoQuarto;

    public function __construct($nomeHospede, $noites, $tipoQuarto) {
        $this->nomeHospede = $nomeHospede;
        $this->noites = $noites;
        $this->tipoQuarto = $tipoQuarto;
    }

    public function valorDiaria() {
        switch ($this->tipoQuarto) {
            case 'Simples':
                return 120;
            case 'Luxo':
                return 200;
            case 'Suíte':
            case 'Suite':
                return 350;
            default:
                return 0;
        }
    }

    public function valorTotal() {
        return $this->valorDiaria() * $this->noites;
    }

    public function valorComDesconto() {
        $total = $this->valorTotal();
        if ($this->noites > 5) {
            return $total * 0.90;
        }
        return $total;
    }

    public function mensagemBoasVindas() {
        return "Bem-vindo(a), {$this->nomeHospede}!";
    }
}
