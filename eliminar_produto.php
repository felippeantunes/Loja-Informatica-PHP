
<?php
require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: painel.php');
    exit;
}

// Verificar se é administrador
if (!isset($_SESSION['nivel']) || (int) $_SESSION['nivel'] !== 1) {
    http_response_code(403);
    exit('Acesso negado.');
}

// Validar ID e token CSRF
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$token = $_POST['csrf_token'] ?? '';

if (!$id || $id < 1 || !validar_token_csrf($token)) {
    http_response_code(400);
    exit('Pedido inválido.');
}

// Procurar a imagem associada ao produto
$consulta = $ligacao->prepare(
    'SELECT imagem FROM produto WHERE id = ?'
);
$consulta->bind_param('i', $id);
$consulta->execute();

$produto = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$produto) {
    header('Location: painel.php');
    exit;
}

// Apagar o produto da base de dados
$stmt = $ligacao->prepare(
    'DELETE FROM produto WHERE id = ?'
);
$stmt->bind_param('i', $id);
$stmt->execute();

$apagado = $stmt->affected_rows === 1;
$stmt->close();

// Se o produto foi apagado, eliminar também a imagem
if ($apagado && !empty($produto['imagem'])) {
    $nomeImagem = basename($produto['imagem']);
    $caminhoImagem = __DIR__ . '/uploads/' . $nomeImagem;

    if (is_file($caminhoImagem)) {
        unlink($caminhoImagem);
    }
}

$_SESSION['mensagem'] = 'Produto eliminado com sucesso!';

header('Location: painel.php', true, 303);
exit;
?>
