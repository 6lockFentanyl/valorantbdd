
<?php

require_once __DIR__ . '/util/Conexao.php';
require_once __DIR__ . '/dao/AgenteDAO.php';
require_once __DIR__ . '/dao/MapaRotacaoDAO.php';

function lerTexto(string $mensagem): string
{
    do {
        echo $mensagem;
        $valor = trim((string) fgets(STDIN));

        if ($valor === '') {
            echo "O campo não pode ficar vazio. Tente novamente.\n";
        }
    } while ($valor === '');

    return $valor;
}

function lerId(): int
{
    while (true) {
        echo "Digite o ID: ";
        $valor = trim((string) fgets(STDIN));

        if (ctype_digit($valor) && (int) $valor > 0) {
            return (int) $valor;
        }

        echo "Digite um ID numérico maior que zero.\n";
    }
}

function confirmarExclusao(): bool
{
    echo "Confirma a exclusão? (s/n): ";
    $confirmacao = strtolower(trim((string) fgets(STDIN)));

    return $confirmacao === 's';
}

try {
    $conexao = Conexao::getConexao();

    $agenteDAO = new AgenteDAO($conexao);
    $mapaDAO = new MapaRotacaoDAO($conexao);
} catch (PDOException $erro) {
    echo "Não foi possível conectar ao banco de dados.\n";
    echo "Confira as configurações em util/Conexao.php e se o MySQL está ligado.\n";
    exit(1);
}

do {
    echo "\n====================================\n";
    echo "       VALORANT - AGENT DATABASE\n";
    echo "====================================\n";

    echo "--- AGENTES ---\n";
    echo "1 - Cadastrar agente\n";
    echo "2 - Listar agentes\n";
    echo "3 - Buscar agente por ID\n";
    echo "4 - Excluir agente\n";

    echo "--- MAPAS ---\n";
    echo "5 - Cadastrar mapa\n";
    echo "6 - Listar mapas\n";
    echo "7 - Buscar mapa por ID\n";
    echo "8 - Excluir mapa\n";
    echo "9 - Atualizar rotação de mapa\n";

    echo "0 - Sair\n";
    echo "Escolha uma opção: ";

    $opcao = trim((string) fgets(STDIN));

    try {
        switch ($opcao) {

            case '1':
                echo "\n--- CADASTRO DE AGENTE ---\n";

                $nome = lerTexto("Nome: ");
                $nacionalidade = lerTexto("Nacionalidade: ");
                $classe = lerTexto("Classe (Duelista, Controlador, Sentinela ou Iniciador): ");
                $basica = lerTexto("Habilidade básica: ");
                $assinatura = lerTexto("Habilidade assinatura: ");
                $ultimate = lerTexto("Ultimate: ");

                $agente = new Agente(
                    $nome,
                    $nacionalidade,
                    $classe,
                    $basica,
                    $assinatura,
                    $ultimate
                );

                if ($agenteDAO->inserir($agente)) {
                    echo "Agente cadastrado com sucesso!\n";
                }

                break;

            case '2':
                echo "\n--- AGENTES CADASTRADOS ---\n";

                $agentes = $agenteDAO->listar();

                if (count($agentes) === 0) {
                    echo "Nenhum agente cadastrado.\n";
                } else {
                    foreach ($agentes as $agente) {
                        echo "\n" . $agente->apresentar();
                        echo "------------------------------------\n";
                    }
                }

                break;

            case '3':
                echo "\n--- BUSCAR AGENTE ---\n";

                $agente = $agenteDAO->buscarPorId(lerId());

                if ($agente !== null) {
                    echo "\n" . $agente->apresentar();
                } else {
                    echo "Não existe agente com esse ID.\n";
                }

                break;

            case '4':
                echo "\n--- EXCLUIR AGENTE ---\n";

                $id = lerId();
                $agente = $agenteDAO->buscarPorId($id);

                if ($agente === null) {
                    echo "Não existe agente com esse ID.\n";
                    break;
                }

                echo "\nAgente encontrado:\n";
                echo $agente->apresentar();

                if (confirmarExclusao()) {
                    echo $agenteDAO->excluir($id)
                        ? "Agente excluído com sucesso.\n"
                        : "Não foi possível excluir o agente.\n";
                } else {
                    echo "Exclusão cancelada.\n";
                }

                break;

            case '5':
                echo "\n--- CADASTRO DE MAPA ---\n";

                $nome = lerTexto("Nome do mapa: ");
                $temporada = lerTexto("Temporada: ");

                echo "Está na rotação? (s/n): ";
                $resposta = strtolower(trim((string) fgets(STDIN)));

                $emRotacao = $resposta === 's';

                $mapa = new MapaRotacao(
                    $nome,
                    $temporada,
                    $emRotacao
                );

                if ($mapaDAO->inserir($mapa)) {
                    echo "Mapa cadastrado com sucesso!\n";
                }

                break;

            case '6':
                echo "\n--- MAPAS CADASTRADOS ---\n";

                $mapas = $mapaDAO->listar();

                if (count($mapas) === 0) {
                    echo "Nenhum mapa cadastrado.\n";
                } else {
                    foreach ($mapas as $mapa) {
                        echo "\n" . $mapa->apresentar();
                        echo "------------------------------------\n";
                    }
                }

                break;

            case '7':
                echo "\n--- BUSCAR MAPA ---\n";

                $mapa = $mapaDAO->buscarPorId(lerId());

                if ($mapa !== null) {
                    echo "\n" . $mapa->apresentar();
                } else {
                    echo "Não existe mapa com esse ID.\n";
                }

                break;

            case '8':
                echo "\n--- EXCLUIR MAPA ---\n";

                $id = lerId();
                $mapa = $mapaDAO->buscarPorId($id);

                if ($mapa === null) {
                    echo "Não existe mapa com esse ID.\n";
                    break;
                }

                echo "\nMapa encontrado:\n";
                echo $mapa->apresentar();

                if (confirmarExclusao()) {
                    if ($mapaDAO->excluir($id)) {
                        echo "Mapa excluído com sucesso!\n";
                    } else {
                        echo "Não foi possível excluir o mapa.\n";
                    }
                } else {
                    echo "Exclusão cancelada.\n";
                }

                break;

            case '9':
                echo "\n--- ATUALIZAR ROTAÇÃO ---\n";

                $id = lerId();
                $mapa = $mapaDAO->buscarPorId($id);

                if ($mapa === null) {
                    echo "Não existe mapa com esse ID.\n";
                    break;
                }

                echo "\n" . $mapa->apresentar();

                echo "Está na rotação? (s/n): ";
                $resposta = strtolower(trim((string) fgets(STDIN)));

                if ($resposta !== 's' && $resposta !== 'n') {
                    echo "Resposta inválida.\n";
                    break;
                }

                $novoStatus = $resposta === 's';

                if ($mapaDAO->atualizarRotacao($id, $novoStatus)) {
                    echo "Rotação atualizada com sucesso!\n";
                } else {
                    echo "O status não foi alterado.\n";
                }

                break;


            case '0':
                echo "Encerrando o VALORANT Agent Database. Até mais!\n";
                break;

            default:
                echo "Opção inválida. Escolha uma opção do menu.\n";
        }
    } catch (PDOException | InvalidArgumentException $erro) {
        echo "Ocorreu um erro ao executar a operação: "
            . $erro->getMessage() . "\n";
    }
} while ($opcao !== '0');
