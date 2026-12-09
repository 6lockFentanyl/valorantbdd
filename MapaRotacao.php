
<?php

require_once __DIR__ . '/Entidade.php';

class MapaRotacao extends Entidade
{
    private string $nome;
    private string $temporada;
    private bool $emRotacao;

    public function __construct(
        string $nome,
        string $temporada,
        bool $emRotacao,
        ?int $id = null
    ) {
        parent::__construct($id);
        $this->nome = $nome;
        $this->temporada = $temporada;
        $this->emRotacao = $emRotacao;
    }
    //getter e setters

    public function apresentar(): string
    {
        return "ID: {$this->id}\n"
            . "Mapa: {$this->nome}\n"
            . "Temporada: {$this->temporada}\n"
            . "Em rotação: " . ($this->emRotacao ? "Sim" : "Não") . "\n";
    }
}
