<?php

session_start();

require_once __DIR__ . '/funcoes.php';

// Aceitar apenas pedidos POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Método não permitido.');
}

// Validar token CSRF
$token = $_POST['csrf_token'] ?? '';
if (!validar_token_csrf($token)) {
    http_response_code(400);
    die('Pedido inválido.');
}

// Criar o carrinho na sessão, caso ainda não exista
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Receber a ação
$acao = $_POST['acao'] ?? '';

// Verificar se a ação é válida
$acoesPermitidas = ['adicionar', 'atualizar', 'remover', 'esvaziar'];

if (!in_array($acao, $acoesPermitidas, true)) {
    die('Ação inválida.');
}

// --------------------------------------
// ADICIONAR PRODUTO
// --------------------------------------

if ($acao === 'adicionar') {

    require_once __DIR__ . '/ligaBD.php';

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);

    if (!$id || $id < 1 || !$quantidade || $quantidade < 1) {
        die('Produto ou quantidade inválidos.');
    }

    // Consultar o produto e o stock
    $consulta = $ligacao->prepare(
        'SELECT id, stock FROM produto WHERE id = ?'
    );

    $consulta->bind_param('i', $id);
    $consulta->execute();

    $produto = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if (!$produto) {
        die('Produto não encontrado.');
    }

    $stockDisponivel = (int) $produto['stock'];

    if ($stockDisponivel < 1) {
        die('Produto sem stock disponível.');
    }

    // Calcular a nova quantidade
    $quantidadeAtual = (int) ($_SESSION['carrinho'][$id] ?? 0);
    $novaQuantidade = $quantidadeAtual + $quantidade;

    // Impedir quantidades superiores ao stock
    if ($novaQuantidade > $stockDisponivel) {
        die('Quantidade superior ao stock disponível. Stock atual: ' .
            $stockDisponivel . ' unidades.');
    }

    $_SESSION['carrinho'][$id] = $novaQuantidade;

    header('Location: carrinho.php');
    exit;
}

// --------------------------------------
// ATUALIZAR QUANTIDADE
// --------------------------------------

if ($acao === 'atualizar') {

    require_once __DIR__ . '/ligaBD.php';

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);

    if (!$id || $id < 1 || !$quantidade || $quantidade < 1) {
        die('Produto ou quantidade inválidos.');
    }

    // Confirmar o stock atual na base de dados
    $consulta = $ligacao->prepare(
        'SELECT stock FROM produto WHERE id = ?'
    );

    $consulta->bind_param('i', $id);
    $consulta->execute();

    $produto = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if (!$produto) {
        die('Produto não encontrado.');
    }

    $stockDisponivel = (int) $produto['stock'];

    // Impedir quantidades superiores ao stock
    if ($quantidade > $stockDisponivel) {
        die('Quantidade superior ao stock disponível. Stock atual: ' .
            $stockDisponivel . ' unidades.');
    }

    // Atualizar apenas se o produto já estiver no carrinho
    if (isset($_SESSION['carrinho'][$id])) {
        $_SESSION['carrinho'][$id] = $quantidade;
    }

    header('Location: carrinho.php');
    exit;
}

// --------------------------------------
// REMOVER PRODUTO
// --------------------------------------

if ($acao === 'remover') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        die('Produto inválido.');
    }

    unset($_SESSION['carrinho'][$id]);

    header('Location: carrinho.php');
    exit;
}

// --------------------------------------
// ESVAZIAR CARRINHO
// --------------------------------------

if ($acao === 'esvaziar') {

    $_SESSION['carrinho'] = [];

    header('Location: carrinho.php');
    exit;
}
