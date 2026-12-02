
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

    public function getNome(): string { return $this->nome; }
    public function getTemporada(): string { return $this->temporada; }
    public function getEmRotacao(): bool { return $this->emRotacao; }

    public function setNome(string $nome): void { $this->nome = $nome; }
    public function setTemporada(string $temporada): void { $this->temporada = $temporada; }
    public function setEmRotacao(bool $emRotacao): void { $this->emRotacao = $emRotacao; }

    public function apresentar(): string
    {
        return "ID: {$this->id}\n"
            . "Mapa: {$this->nome}\n"
            . "Temporada: {$this->temporada}\n"
            . "Em rotação: " . ($this->emRotacao ? "Sim" : "Não") . "\n";
    }
}
