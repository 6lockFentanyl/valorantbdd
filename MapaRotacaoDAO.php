
<?php

require_once __DIR__ . '/../model/MapaRotacao.php';
require_once __DIR__ . '/CrudDAOInterface.php';

class MapaRotacaoDAO implements CrudDAOInterface
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    public function inserir(object $objeto): bool
    {
        if (!$objeto instanceof MapaRotacao) {
            throw new InvalidArgumentException(
                'O objeto informado não é um mapa.'
            );
        }

        $sql = 'INSERT INTO mapas
            (nome, temporada, em_rotacao)
            VALUES
            (:nome, :temporada, :rotacao)';

        $stmt = $this->conexao->prepare($sql);

        return $stmt->execute([
            ':nome' => $objeto->getNome(),
            ':temporada' => $objeto->getTemporada(),
            ':rotacao' => $objeto->getEmRotacao() ? 1 : 0
        ]);
    }

    public function listar(): array
    {
        $stmt = $this->conexao->query(
            'SELECT * FROM mapas ORDER BY id'
        );

        $mapas = [];

        while ($linha = $stmt->fetch()) {
            $mapas[] = $this->montarMapa($linha);
        }

        return $mapas;
    }

    public function buscarPorId(int $id): ?object
    {
        $stmt = $this->conexao->prepare(
            'SELECT * FROM mapas WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();

        return $linha ? $this->montarMapa($linha) : null;
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->conexao->prepare(
            'DELETE FROM mapas WHERE id = :id'
        );

        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function atualizarRotacao(int $id, bool $emRotacao): bool
    {
        $stmt = $this->conexao->prepare(
            'UPDATE mapas SET em_rotacao = :rotacao WHERE id = :id'
        );
        return $stmt->execute([
            ':rotacao' => $emRotacao ? 1 : 0,
            ':id' => $id
        ]);
    }

    private function montarMapa(array $linha): MapaRotacao
    {
        return new MapaRotacao(
            $linha['nome'],
            $linha['temporada'],
            (bool) $linha['em_rotacao'],
            (int) $linha['id']
        );
    }
}
