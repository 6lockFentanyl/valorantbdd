<?php

require_once __DIR__ . '/Entidade.php';

class Agente extends Entidade
{
    private string $nome;
    private string $nacionalidade;
    private string $classe;
    private string $habilidadeBasica;
    private string $habilidadeAssinatura;
    private string $ultimate;

    public function __construct(
        string $nome,
        string $nacionalidade,
        string $classe,
        string $habilidadeBasica,
        string $habilidadeAssinatura,
        string $ultimate,
        ?int $id = null
    ) {
        parent::__construct($id);
        $this->nome = $nome;
        $this->nacionalidade = $nacionalidade;
        $this->classe = $classe;
        $this->habilidadeBasica = $habilidadeBasica;
        $this->habilidadeAssinatura = $habilidadeAssinatura;
        $this->ultimate = $ultimate;
    }

//get e set

    public function apresentar(): string
    {
        return "ID: {$this->id}\n"
            . "Nome: {$this->nome}\n"
            . "Nacionalidade: {$this->nacionalidade}\n"
            . "Classe: {$this->classe}\n"
            . "Habilidade básica: {$this->habilidadeBasica}\n"
            . "Habilidade assinatura: {$this->habilidadeAssinatura}\n"
            . "Ultimate: {$this->ultimate}\n";
    }
}
