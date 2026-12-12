
<?php

require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

// Aceitar apenas pedidos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['mensagem'] = 'Pedido inválido.';
    header('Location: painel.php', true, 303);
    exit;
}

// Validar ID e token CSRF
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$token = $_POST['csrf_token'] ?? '';

if (!$id || $id < 1 || !validar_token_csrf($token)) {
    $_SESSION['mensagem'] = 'Pedido inválido.';
    header('Location: painel.php', true, 303);
    exit;
}

// Procurar a imagem associada ao produto
$consulta = $ligacao->prepare(
    'SELECT imagem FROM produto WHERE id = ?'
);

if (!$consulta) {
    $_SESSION['mensagem'] = 'Erro ao consultar o produto.';
    header('Location: painel.php', true, 303);
    exit;
}

$consulta->bind_param('i', $id);

if (!$consulta->execute()) {
    $consulta->close();
    $_SESSION['mensagem'] = 'Erro ao consultar o produto.';
    header('Location: painel.php', true, 303);
    exit;
}

$produto = $consulta->get_result()->fetch_assoc();
$consulta->close();

if (!$produto) {
    $_SESSION['mensagem'] = 'Produto não encontrado.';
    header('Location: painel.php', true, 303);
    exit;
}

// Apagar o produto da base de dados
$apagar = $ligacao->prepare(
    'DELETE FROM produto WHERE id = ?'
);

if (!$apagar) {
    $_SESSION['mensagem'] = 'Erro ao preparar a eliminação.';
    header('Location: painel.php', true, 303);
    exit;
}

$apagar->bind_param('i', $id);

if (!$apagar->execute()) {
    $apagar->close();
    $_SESSION['mensagem'] = 'Não foi possível apagar o produto.';
    header('Location: painel.php', true, 303);
    exit;
}

$apagado = $apagar->affected_rows === 1;
$apagar->close();

// Eliminar a imagem apenas se o produto foi apagado
if ($apagado) {

    if (!empty($produto['imagem'])) {
        $nomeImagem = basename($produto['imagem']);
        $caminhoImagem = __DIR__ . '/uploads/' . $nomeImagem;

        if (is_file($caminhoImagem)) {
            unlink($caminhoImagem);
        }
    }

    $_SESSION['mensagem'] = 'Produto apagado com sucesso!';
} else {
    $_SESSION['mensagem'] = 'Não foi possível apagar o produto.';
}

$ligacao->close();

header('Location: painel.php', true, 303);
exit;
