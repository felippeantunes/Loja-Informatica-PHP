<?php
session_start();

require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

// Contar os artigos no carrinho
$totalCarrinho = 0;

if (isset($_SESSION['carrinho']) && is_array($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $quantidade) {
        $totalCarrinho += (int) $quantidade;
    }
}

// Definir a página atual
$pagina = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);

if (!$pagina || $pagina < 1) {
    $pagina = 1;
}

// Produtos por página
$limite = 8;
$offset = ($pagina - 1) * $limite;

// Contar o total de produtos
$consultaTotal = $ligacao->prepare(
    'SELECT COUNT(*) AS total FROM produto'
);

$consultaTotal->execute();
$totalProdutos = (int) $consultaTotal->get_result()->fetch_assoc()['total'];

// Calcular o número de páginas
$totalPaginas = (int) ceil($totalProdutos / $limite);

// Evitar páginas fora do intervalo
if ($totalPaginas > 0 && $pagina > $totalPaginas) {
    $pagina = $totalPaginas;
    $offset = ($pagina - 1) * $limite;
}

// Procurar os produtos da página atual
$consulta = $ligacao->prepare(
    'SELECT id, nome, marca, preco, stock, imagem
     FROM produto
     ORDER BY nome ASC
     LIMIT ? OFFSET ?'
);

$consulta->bind_param('ii', $limite, $offset);
$consulta->execute();

$resultado = $consulta->get_result();
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - Loja de Informática</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="pagina-catalogo">

        <div class="catalogo-hero">
            <div>
                <h2>Catálogo de Produtos</h2>
                <p class="catalogo-sub">
                    <?= $totalProdutos ?> produtos disponíveis para consulta na loja.
                </p>
            </div>

            <a href="carrinho.php" class="link-carrinho">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                <span>O meu carrinho</span>
                <span class="carrinho-badge"><?= $totalCarrinho ?></span>
            </a>
        </div>

        <div class="produtos">

            <?php while ($produto = $resultado->fetch_assoc()): ?>
                <?php
                $urlImagem = imagem_produto_url($produto['imagem'] ?? null);
                $stockAtual = (int) $produto['stock'];
                ?>

                <a href="produto.php?id=<?= (int) $produto['id'] ?>" class="produto-card">

                    <div class="imagem-produto">
                        <?php if ($urlImagem !== null): ?>
                            <img src="<?= e($urlImagem) ?>" alt="<?= e($produto['nome']) ?>">
                        <?php else: ?>
                            <div class="placeholder-produto" aria-hidden="true">
                                <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                                    <path d="M8 21h8"></path>
                                    <path d="M12 17v4"></path>
                                </svg>
                                <span>Sem imagem</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <p class="produto-card-marca"><?= e($produto['marca']) ?></p>

                    <h3><?= e($produto['nome']) ?></h3>

                    <div class="produto-card-footer">
                        <p class="preco">
                            <?= number_format((float) $produto['preco'], 2, ',', '.') ?> €
                        </p>

                        <?php if ($stockAtual === 0): ?>
                            <span class="badge badge-esgotado">Esgotado</span>
                        <?php elseif ($stockAtual <= 5): ?>
                            <span class="badge badge-stock-baixo">Últimas un.</span>
                        <?php else: ?>
                            <span class="badge badge-disponivel">Disponível</span>
                        <?php endif; ?>
                    </div>

                </a>

            <?php endwhile; ?>

        </div>

        <div class="paginacao">

            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <?php if ($i === $pagina): ?>
                    <strong><?= $i ?></strong>
                <?php else: ?>
                    <a href="?pagina=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

        </div>

    </main>

    <?php include __DIR__ . '/rodape.php'; ?>
    <?php include __DIR__ . '/chatbot_widget.php'; ?>

</body>

</html>