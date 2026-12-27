<?php

/*
 * Linha do tempo do Projeto VERITAS.
 *
 * Nesta primeira versão, a linha do tempo apresenta
 * os acontecimentos cadastrados no caso em ordem cronológica.
 */

require_once __DIR__ . '/../config/conexao.php';

// Verifica se existe usuário autenticado.
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php?pagina=login');
    exit;
}

$usuarioId = (int) $_SESSION['usuario_id'];

$casoId = filter_input(
    INPUT_GET,
    'caso_id',
    FILTER_VALIDATE_INT
);

if (!$casoId) {
    header('Location: index.php?pagina=casos');
    exit;
}

$caso = null;
$acontecimentos = [];
$mensagemErro = '';

try {
    $pdo = conectarBanco();

    /*
     * Busca o caso somente se ele pertencer
     * ao usuário atualmente autenticado.
     */
    $consultaCaso = $pdo->prepare(
        'SELECT
            id,
            titulo,
            descricao,
            status
         FROM casos
         WHERE id = :caso_id
           AND usuario_id = :usuario_id
         LIMIT 1'
    );

    $consultaCaso->execute([
        ':caso_id' => $casoId,
        ':usuario_id' => $usuarioId
    ]);

    $caso = $consultaCaso->fetch();

    if (!$caso) {
        http_response_code(404);

        echo '<section class="pagina-erro">';
        echo '<div class="container">';
        echo '<h1>Caso não encontrado</h1>';
        echo '<p>Este caso não existe ou não pertence à sua conta.</p>';
        echo '<a href="index.php?pagina=casos" ';
        echo 'class="botao-principal">';
        echo 'Voltar para meus casos';
        echo '</a>';
        echo '</div>';
        echo '</section>';

        return;
    }

    /*
     * Busca os acontecimentos do caso.
     *
     * Os registros são organizados pela data e pelo horário.
     * Registros sem data ficam depois dos registros datados.
     */
    $consultaAcontecimentos = $pdo->prepare(
        'SELECT
            a.id,
            a.titulo,
            a.descricao,
            a.data_evento,
            a.hora_evento,
            l.nome AS nome_local
         FROM acontecimentos AS a
         LEFT JOIN locais AS l
            ON l.id = a.local_id
         WHERE a.caso_id = :caso_id
         ORDER BY
            a.data_evento ASC,
            a.hora_evento ASC,
            a.id ASC'
    );

    $consultaAcontecimentos->execute([
        ':caso_id' => $casoId
    ]);

    $acontecimentos = $consultaAcontecimentos->fetchAll();
} catch (PDOException $erro) {
    error_log(
        'Erro na linha do tempo: '
        . $erro->getMessage()
    );

    $mensagemErro =
        'Não foi possível carregar a linha do tempo.';
}
?>

<section class="pagina-linha-tempo">
    <div class="container">

        <div class="linha-tempo-navegacao">
            <a
                href="index.php?pagina=caso&id=<?= (int) $caso['id'] ?>"
                class="link-voltar"
            >
                ← Voltar para o caso
            </a>
        </div>

        <div class="cabecalho-linha-tempo">
            <span class="etiqueta">
                CASO #<?= (int) $caso['id'] ?>
            </span>

            <h1>Linha do <span>tempo.</span></h1>

            <p>
                <?= htmlspecialchars(
                    $caso['titulo'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </p>
        </div>

        <?php if ($mensagemErro !== ''): ?>
            <div class="mensagem mensagem-erro">
                <?= htmlspecialchars(
                    $mensagemErro,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>
            </div>
        <?php endif; ?>

        <?php if (count($acontecimentos) === 0): ?>

            <div class="linha-tempo-vazia">
                <h2>Nenhum acontecimento cadastrado</h2>

                <p>
                    Cadastre acontecimentos para construir
                    a linha cronológica deste caso.
                </p>

                <a
                    href="index.php?pagina=acontecimentos&caso_id=<?= (int) $caso['id'] ?>"
                    class="botao-principal"
                >
                    Cadastrar acontecimento
                </a>
            </div>

        <?php else: ?>

            <div class="linha-tempo">

                <?php foreach ($acontecimentos as $acontecimento): ?>

                    <article class="linha-tempo-item">

                        <div class="linha-tempo-marcador">
                            <span></span>
                        </div>

                        <div class="linha-tempo-conteudo">

                            <div class="linha-tempo-data">
                                <?php if (
                                    $acontecimento['data_evento']
                                    !== null
                                ): ?>

                                    <?= date(
                                        'd/m/Y',
                                        strtotime(
                                            $acontecimento['data_evento']
                                        )
                                    ) ?>

                                <?php else: ?>

                                    Data não informada

                                <?php endif; ?>

                                <?php if (
                                    $acontecimento['hora_evento']
                                    !== null
                                    && $acontecimento['hora_evento']
                                    !== ''
                                ): ?>

                                    —
                                    <?= substr(
                                        $acontecimento['hora_evento'],
                                        0,
                                        5
                                    ) ?>

                                <?php endif; ?>
                            </div>

                            <h2>
                                <?= htmlspecialchars(
                                    $acontecimento['titulo'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </h2>

                            <?php if (
                                $acontecimento['descricao']
                                !== null
                                && $acontecimento['descricao'] !== ''
                            ): ?>

                                <p>
                                    <?= nl2br(
                                        htmlspecialchars(
                                            $acontecimento['descricao'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        )
                                    ) ?>
                                </p>

                            <?php endif; ?>

                            <?php if (
                                $acontecimento['nome_local']
                                !== null
                            ): ?>

                                <div class="linha-tempo-local">
                                    Local:
                                    <?= htmlspecialchars(
                                        $acontecimento['nome_local'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </div>

                            <?php endif; ?>

                        </div>
                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>