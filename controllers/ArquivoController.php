<?php


require_once __DIR__ . '/../config/conexao.php';
require_once __DIR__ . '/../config/configuracoes_locais.php';

// 1. Verifica se o usuário está autenticado.
$usuarioId = $_SESSION['usuario_id'] ?? null;

if (!$usuarioId) {
    http_response_code(403);
    exit('Acesso não autorizado.');
}

// 2. Recebe e valida o ID do arquivo.
$arquivoId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$arquivoId || $arquivoId < 1) {
    http_response_code(400);
    exit('Identificador de arquivo inválido.');
}

// 3. Estabelece a conexão com o banco.
$pdo = conectarBanco();

// 4. Busca o arquivo e verifica seu proprietário.
$consulta = $pdo->prepare(
    'SELECT
        a.nome_interno,
        a.tipo_mime
     FROM arquivos a
     INNER JOIN evidencias e
        ON e.id = a.evidencia_id
     INNER JOIN casos c
        ON c.id = e.caso_id
     WHERE a.id = :arquivo_id
       AND c.usuario_id = :usuario_id
     LIMIT 1'
);

$consulta->execute([
    ':arquivo_id' => $arquivoId,
    ':usuario_id' => $usuarioId
]);

$arquivo = $consulta->fetch();

if (!$arquivo) {
    http_response_code(404);
    exit('Arquivo não encontrado.');
}

// 5. Valida o nome interno do arquivo.
if (!preg_match(
    '/\A[a-f0-9]{32}\.(pdf|jpg|png)\z/',
    $arquivo['nome_interno']
)) {
    http_response_code(404);
    exit('Arquivo inválido.');
}

// 6. Localiza o arquivo no armazenamento.
$pasta = realpath(PASTA_ARMAZENAMENTO_EVIDENCIAS);

if ($pasta === false) {
    http_response_code(500);
    exit('Armazenamento indisponível.');
}

$caminho = realpath(
    $pasta . DIRECTORY_SEPARATOR
    . $arquivo['nome_interno']
);

if (
    $caminho === false
    || dirname($caminho) !== $pasta
    || !is_file($caminho)
    || !is_readable($caminho)
) {
    http_response_code(404);
    exit('Arquivo não encontrado no armazenamento.');
}

// 7. Verifica o tipo real do arquivo.
$tiposPermitidos = [
    'application/pdf',
    'image/jpeg',
    'image/png'
];

$finfo = new finfo(FILEINFO_MIME_TYPE);
$tipoMime = $finfo->file($caminho);

if (
    !in_array($tipoMime, $tiposPermitidos, true)
    || $tipoMime !== $arquivo['tipo_mime']
) {
    http_response_code(415);
    exit('Formato de arquivo não permitido.');
}

// 8. Libera a sessão e limpa o buffer de saída.
session_write_close();

if (ob_get_level() > 0) {
    ob_end_clean();
}

// 9. Envia o arquivo para o navegador.
header('Content-Type: ' . $tipoMime);
header('Content-Disposition: inline');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');

readfile($caminho);

exit;
