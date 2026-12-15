<?php
session_start();
require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

// Receber e validar o ID do produto
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    die('Produto não encontrado.');
}

// Procurar o produto na base de dados
$consulta = $ligacao->prepare(
    'SELECT id, nome, marca, categoria, descricao, imagem, preco, stock
     FROM produto
     WHERE id = ?'
);

$consulta->bind_param('i', $id);
$consulta->execute();

$produto = $consulta->get_result()->fetch_assoc();
$consulta->close();

// Verificar se o produto existe
if (!$produto) {
    http_response_code(404);
    die('Produto não encontrado.');
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($produto['nome']) ?> - Loja de Informática</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="pagina-produto">

        <a href="catalogo.php" class="breadcrumb-voltar">← Voltar ao catálogo</a>

        <?php
        $urlImagem = imagem_produto_url($produto['imagem'] ?? null);
        $stockAtual = (int) $produto['stock'];
        ?>

        <div class="produto-detalhe">

            <div class="produto-media">
                <?php if ($urlImagem !== null): ?>
                    <img src="<?= e($urlImagem) ?>" alt="<?= e($produto['nome']) ?>">
                <?php else: ?>
                    <div class="placeholder-produto" aria-hidden="true">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                            <path d="M8 21h8"></path>
                            <path d="M12 17v4"></path>
                        </svg>
                        <span>Sem imagem disponível</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="detalhes">

                <div class="produto-meta-tags">
                    <span class="badge badge-admin"><?= e($produto['marca']) ?></span>
                    <span class="badge badge-neutro"><?= e($produto['categoria'] ?? 'Sem categoria') ?></span>
                </div>

                <h1><?= e($produto['nome']) ?></h1>

                <p class="produto-descricao">
                    <?= nl2br(e($produto['descricao'] ?? 'Sem descrição disponível para este produto.')) ?>
                </p>

                <p class="produto-preco-destaque">
                    <?= number_format((float) $produto['preco'], 2, ',', '.') ?> €
                </p>

                <?php if ($stockAtual > 0): ?>

                    <?php if ($stockAtual <= 5): ?>
                        <span class="badge badge-stock-baixo">
                            Últimas unidades: <?= $stockAtual ?> em stock
                        </span>
                    <?php else: ?>
                        <span class="badge badge-disponivel">
                            Disponível: <?= $stockAtual ?> unidades
                        </span>
                    <?php endif; ?>

                    <form action="carrinho_acao.php" method="post" class="produto-compra-form">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(gerar_token_csrf()) ?>">

                        <input
                            type="hidden"
                            name="acao"
                            value="adicionar">

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int) $produto['id'] ?>">

                        <div>
                            <label for="quantidade">Quantidade</label>
                            <input
                                type="number"
                                id="quantidade"
                                name="quantidade"
                                value="1"
                                min="1"
                                max="<?= $stockAtual ?>"
                                required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            Adicionar ao carrinho
                        </button>

                    </form>

                <?php else: ?>

                    <span class="badge badge-esgotado">Produto esgotado</span>

                <?php endif; ?>

            </div>

        </div>

    </main>

    <?php include __DIR__ . '/rodape.php'; ?>
    <?php include __DIR__ . '/chatbot_widget.php'; ?>

</body>

</html>