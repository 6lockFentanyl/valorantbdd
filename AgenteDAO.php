
<?php

require_once __DIR__ . '/../model/Agente.php';
require_once __DIR__ . '/CrudDAOInterface.php';

class AgenteDAO implements CrudDAOInterface
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    public function inserir(object $objeto): bool
    {
        if (!$objeto instanceof Agente) {
            throw new InvalidArgumentException('O objeto informado não é um agente.');
        }

        $sql = 'INSERT INTO agentes
            (nome, nacionalidade, classe, habilidade_basica, habilidade_assinatura, ultimate)
            VALUES
            (:nome, :nacionalidade, :classe, :basica, :assinatura, :ultimate)';

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':nome' => $objeto->getNome(),
            ':nacionalidade' => $objeto->getNacionalidade(),
            ':classe' => $objeto->getClasse(),
            ':basica' => $objeto->getHabilidadeBasica(),
            ':assinatura' => $objeto->getHabilidadeAssinatura(),
            ':ultimate' => $objeto->getUltimate()
        ]);
    }

    public function listar(): array
    {
        $stmt = $this->conexao->query('SELECT * FROM agentes ORDER BY id');
        $agentes = [];

        while ($linha = $stmt->fetch()) {
            $agentes[] = $this->montarAgente($linha);
        }

        return $agentes;
    }

    public function buscarPorId(int $id): ?object
    {
        $stmt = $this->conexao->prepare(
            'SELECT * FROM agentes WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();

        return $linha ? $this->montarAgente($linha) : null;
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->conexao->prepare(
            'DELETE FROM agentes WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    private function montarAgente(array $linha): Agente
    {
        return new Agente(
            $linha['nome'],
            $linha['nacionalidade'],
            $linha['classe'],
            $linha['habilidade_basica'],
            $linha['habilidade_assinatura'],
            $linha['ultimate'],
            (int) $linha['id']
        );
    }
}
