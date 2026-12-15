<?php

session_start();

require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

// Criar o carrinho caso ainda não exista
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Obter os produtos guardados no carrinho
$carrinho = $_SESSION['carrinho'];

$produtosCarrinho = [];
$avisos = [];

// Consultar os produtos na base de dados
foreach ($carrinho as $id => $quantidade) {

    $id = (int) $id;
    $quantidade = (int) $quantidade;

    if ($id < 1 || $quantidade < 1) {
        unset($_SESSION['carrinho'][$id]);
        continue;
    }

    $consulta = $ligacao->prepare(
        'SELECT id, nome, preco, stock, imagem
         FROM produto
         WHERE id = ?'
    );

    $consulta->bind_param('i', $id);
    $consulta->execute();

    $produto = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    // Verificar se o produto ainda existe
    if (!$produto) {
        unset($_SESSION['carrinho'][$id]);
        $avisos[] = 'Um produto foi removido porque já não existe.';
        continue;
    }

    // Verificar se existe stock disponível
    if ((int) $produto['stock'] < 1) {
        unset($_SESSION['carrinho'][$id]);

        $avisos[] = $produto['nome'] .
            ' está esgotado e foi removido do carrinho.';

        continue;
    }

    // Ajustar a quantidade ao stock disponível
    if ($quantidade > (int) $produto['stock']) {

        $quantidade = (int) $produto['stock'];

        $_SESSION['carrinho'][$id] = $quantidade;

        $avisos[] = 'A quantidade de ' . $produto['nome'] .
            ' foi ajustada ao stock disponível.';
    }

    $produto['quantidade'] = $quantidade;

    $produto['subtotal'] =
        (float) $produto['preco'] * $quantidade;

    $produtosCarrinho[] = $produto;
}

// Calcular os totais
$totalSemIVA = 0;

foreach ($produtosCarrinho as $produto) {
    $totalSemIVA += $produto['subtotal'];
}

// Calcular o IVA de 23%
$valorIVA = $totalSemIVA * 0.23;

// Calcular o total com IVA
$totalComIVA = $totalSemIVA + $valorIVA;

// Verificar se o utilizador está autenticado
$utilizadorAutenticado = isset($_SESSION['user']);

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O meu carrinho - Loja de Informática</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php require_once __DIR__ . '/cabecalho.php'; ?>

    <main class="pagina-carrinho">

        <h1 class="pagina-titulo">O meu carrinho</h1>

        <div class="card-box">

            <?php if (!empty($avisos)): ?>
                <?php foreach ($avisos as $aviso): ?>
                    <p class="alerta alerta-erro"><?= e($aviso) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (empty($produtosCarrinho)): ?>

                <div class="estado-vazio">
                    <p>O teu carrinho está vazio.</p>
                    <a href="catalogo.php" class="btn btn-primary">Explorar catálogo</a>
                </div>

            <?php else: ?>

                <div class="tabela-wrap">
                    <table class="tabela-moderna">
                        <thead>
                            <tr>
                                <th>Imagem</th>
                                <th>Produto</th>
                                <th>Preço</th>
                                <th>Quantidade</th>
                                <th>Subtotal</th>
                                <th>Ação</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($produtosCarrinho as $produto): ?>
                                <?php $urlImagem = imagem_produto_url($produto['imagem'] ?? null); ?>
                                <tr>
                                    <td>
                                        <span class="thumb-box">
                                            <?php if ($urlImagem !== null): ?>
                                                <img src="<?= e($urlImagem) ?>" alt="<?= e($produto['nome']) ?>">
                                            <?php else: ?>
                                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                                                    <path d="M8 21h8"></path>
                                                    <path d="M12 17v4"></path>
                                                </svg>
                                            <?php endif; ?>
                                        </span>
                                    </td>

                                    <td>
                                        <strong><?= e($produto['nome']) ?></strong>
                                    </td>

                                    <td>
                                        <?= number_format((float) $produto['preco'], 2, ',', '.') ?> €
                                    </td>

                                    <td>
                                        <form action="carrinho_acao.php" method="post" style="display:inline-flex; align-items:center; gap:8px; margin:0;">
                                            <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                                            <input type="hidden" name="acao" value="atualizar">
                                            <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                            <input
                                                type="number"
                                                name="quantidade"
                                                value="<?= (int) $produto['quantidade'] ?>"
                                                min="1"
                                                max="<?= (int) $produto['stock'] ?>"
                                                style="width:70px; padding:7px 8px;"
                                                required>
                                            <button type="submit" class="btn btn-primary btn-sm">Atualizar</button>
                                        </form>
                                    </td>

                                    <td>
                                        <strong><?= number_format((float) $produto['subtotal'], 2, ',', '.') ?> €</strong>
                                    </td>

                                    <td>
                                        <form action="carrinho_acao.php" method="post" style="display:inline; margin:0;">
                                            <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                                            <input type="hidden" name="acao" value="remover">
                                            <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm">Remover</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="carrinho-resumo">

                    <div class="carrinho-acoes-barra">
                        <a href="catalogo.php" class="btn btn-secondary">← Continuar a comprar</a>

                        <form action="carrinho_acao.php" method="post" style="display:inline; margin:0;">
                            <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                            <input type="hidden" name="acao" value="esvaziar">
                            <button type="submit" class="btn btn-danger">Esvaziar carrinho</button>
                        </form>
                    </div>

                    <div class="carrinho-totais">
                        <div class="carrinho-totais-linha">
                            <span>Subtotal sem IVA</span>
                            <span><?= number_format($totalSemIVA, 2, ',', '.') ?> €</span>
                        </div>
                        <div class="carrinho-totais-linha">
                            <span>IVA (23%)</span>
                            <span><?= number_format($valorIVA, 2, ',', '.') ?> €</span>
                        </div>
                        <div class="carrinho-totais-final">
                            <span>Total com IVA</span>
                            <span><?= number_format($totalComIVA, 2, ',', '.') ?> €</span>
                        </div>

                        <div style="margin-top: 16px;">
                            <?php if ($utilizadorAutenticado): ?>
                                <a href="finalizar_compra.php" class="btn btn-success" style="width:100%;">
                                    Finalizar compra
                                </a>
                            <?php else: ?>
                                <a href="login.php?retorno=carrinho.php" class="btn btn-success" style="width:100%;">
                                    Iniciar sessão para finalizar a compra
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

            <?php endif; ?>

        </div>

    </main>

    <?php include __DIR__ . '/rodape.php'; ?>
    <?php include __DIR__ . '/chatbot_widget.php'; ?>

</body>

</html>
