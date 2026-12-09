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

    public function getNome(): string 
    {
        return $this->nome; 
    }
    public function getNacionalidade(): string 
    { 
        return $this->nacionalidade; 
    }
    public function getClasse(): string 
    { 
        return $this->classe; 
    }
    public function getHabilidadeBasica(): string 
    { 
        return $this->habilidadeBasica; 
    }
    public function getHabilidadeAssinatura(): string 
    { 
        return $this->habilidadeAssinatura; 
    }
    public function getUltimate(): string 
    { 
        return $this->ultimate; 
    }

    public function setNome(string $nome): void 
    { 
        $this->nome = $nome; 
    }
    public function setNacionalidade(string $nacionalidade): void 
    { 
        $this->nacionalidade = $nacionalidade; 
    }
    public function setClasse(string $classe): void 
    { 
        $this->classe = $classe; 
    }
    public function setHabilidadeBasica(string $habilidade): void 
    { 
        $this->habilidadeBasica = $habilidade; 
    }
    public function setHabilidadeAssinatura(string $habilidade): void 
    { 
        $this->habilidadeAssinatura = $habilidade; 
    }
    public function setUltimate(string $ultimate): void 
    { 
        $this->ultimate = $ultimate; 
    }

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
