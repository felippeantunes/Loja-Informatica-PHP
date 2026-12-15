<?php
require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

$mensagem = $_SESSION['mensagem'] ?? '';
unset($_SESSION['mensagem']);

$pesquisa = trim($_GET['pesquisa'] ?? '');
$categoria = $_GET['categoria'] ?? '';
$soEmStock = isset($_GET['em_stock']);
$ordem = $_GET['ordem'] ?? 'nome_az';

$ordenacoes = [
    'nome_az'       => 'nome ASC',
    'nome_za'       => 'nome DESC',
    'preco_maior'   => 'preco DESC',
    'preco_menor'   => 'preco ASC',
    'stock_maior'   => 'stock DESC',
    'stock_menor'   => 'stock ASC',
    'esgotados'     => 'stock ASC',
    'stock_baixo'   => 'stock ASC'
];

if (!array_key_exists($ordem, $ordenacoes)) {
    $ordem = 'nome_az';
}
$consultaCategorias = $ligacao->prepare(
    "SELECT DISTINCT categoria FROM produto
     WHERE categoria IS NOT NULL AND categoria <> ''
     ORDER BY categoria"
);
$consultaCategorias->execute();
$categorias = $consultaCategorias->get_result();

$condicoes = [];
$parametros = [];

if ($pesquisa !== '') {
    $condicoes[] = '(nome LIKE ? OR marca LIKE ?)';
    $termo = '%' . $pesquisa . '%';
    $parametros[] = $termo;
    $parametros[] = $termo;
}

if ($categoria !== '') {
    $condicoes[] = 'categoria = ?';
    $parametros[] = $categoria;
}

if ($soEmStock) {
    $condicoes[] = 'stock > 0';
}

$sql = 'SELECT id, nome, marca, categoria, imagem, preco, stock FROM produto';

if ($condicoes !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $condicoes);
}

$sql .= ' ORDER BY ' . $ordenacoes[$ordem];

$consulta = $ligacao->prepare($sql);
$consulta->execute($parametros);
$produtos = $consulta->get_result();
?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Produtos - Loja de Informática</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="pagina-painel">

        <div class="card-box">

            <?php if ($mensagem !== ''): ?>
                <p class="alerta alerta-sucesso">
                    <?= e($mensagem) ?>
                </p>
            <?php endif; ?>

            <div class="painel-topo">
                <div>
                    <h1>Bem-vindo(a), <?= e($_SESSION['nome']) ?></h1>
                    <p class="painel-sub">Gestão de catálogo, preços e controlo de stock</p>
                </div>

                <div class="painel-acoes">
                    <a href="adicionar_produto.php" class="btn btn-success">+ Novo produto</a>

                    <?php if ((int) $_SESSION['nivel'] === 1): ?>
                        <a href="admin.php" class="btn btn-primary">Administração</a>
                    <?php endif; ?>

                    <form method="post" action="logout.php" style="display:inline; margin:0; padding:0; background:none;">
                        <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                        <button type="submit" class="btn btn-danger">Sair</button>
                    </form>
                </div>
            </div>

            <form method="get" id="filtros" class="filtros-box">

                <label for="pesquisa">Nome ou marca</label>
                <input type="search" id="pesquisa" name="pesquisa" placeholder="Pesquisar..." value="<?= e($pesquisa) ?>">

                <label for="categoria">Categoria</label>
                <select id="categoria" name="categoria">
                    <option value="">Todas</option>
                    <?php while ($linha = $categorias->fetch_assoc()): ?>
                        <?php $opcao = $linha['categoria']; ?>
                        <option value="<?= e($opcao) ?>" <?= $opcao === $categoria ? 'selected' : '' ?>>
                            <?= e($opcao) ?>
                        </option>
                    <?php endwhile; ?>
                </select>

                <label>
                    <input type="checkbox" name="em_stock" <?= $soEmStock ? 'checked' : '' ?>>
                    Só em stock
                </label>

                <button type="submit" class="btn btn-primary btn-sm">Pesquisar</button>
                <a href="painel.php" class="btn btn-secondary btn-sm">Limpar filtros</a>

            </form>

            <div class="painel-meta-barra">
                <p style="margin:0;">
                    <strong>Produtos encontrados:</strong> <?= $produtos->num_rows ?>
                </p>

                <div style="display:flex; align-items:center; gap:10px;">
                    <label for="ordem"><strong>Organizar por:</strong></label>
                    <select id="ordem" name="ordem" form="filtros" onchange="this.form.submit()">
                        <option value="nome_az" <?= $ordem === 'nome_az' ? 'selected' : '' ?>>Nome (A-Z)</option>
                        <option value="nome_za" <?= $ordem === 'nome_za' ? 'selected' : '' ?>>Nome (Z-A)</option>
                        <option value="preco_menor" <?= $ordem === 'preco_menor' ? 'selected' : '' ?>>Preço mais baixo</option>
                        <option value="preco_maior" <?= $ordem === 'preco_maior' ? 'selected' : '' ?>>Preço mais alto</option>
                        <option value="stock_menor" <?= $ordem === 'stock_menor' ? 'selected' : '' ?>>Menor stock</option>
                        <option value="stock_maior" <?= $ordem === 'stock_maior' ? 'selected' : '' ?>>Maior stock</option>
                        <option value="esgotados" <?= $ordem === 'esgotados' ? 'selected' : '' ?>>Esgotados primeiro</option>
                        <option value="stock_baixo" <?= $ordem === 'stock_baixo' ? 'selected' : '' ?>>Stock baixo primeiro</option>
                    </select>
                </div>
            </div>

            <?php if ($produtos->num_rows === 0): ?>
                <div class="estado-vazio">
                    <p>Nenhum produto encontrado para os filtros aplicados.</p>
                </div>
            <?php else: ?>

                <div class="tabela-wrap">
                    <table class="tabela-moderna">
                        <thead>
                            <tr>
                                <th>Imagem</th>
                                <th>Nome</th>
                                <th>Marca</th>
                                <th>Categoria</th>
                                <th>Preço</th>
                                <th>Stock</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php while ($produto = $produtos->fetch_assoc()): ?>
                                <?php
                                $stock = (int) $produto['stock'];
                                $urlImagem = imagem_produto_url($produto['imagem'] ?? null);
                                ?>
                                <tr>
                                    <td>
                                        <span class="thumb-box">
                                            <?php if ($urlImagem !== null): ?>
                                                <img src="<?= e($urlImagem) ?>" alt="Imagem de <?= e($produto['nome']) ?>">
                                            <?php else: ?>
                                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                                                    <path d="M8 21h8"></path>
                                                    <path d="M12 17v4"></path>
                                                </svg>
                                            <?php endif; ?>
                                        </span>
                                    </td>

                                    <td><strong><?= e($produto['nome']) ?></strong></td>

                                    <td><?= e($produto['marca']) ?></td>

                                    <td>
                                        <span class="badge badge-neutro"><?= e($produto['categoria'] ?? 'Sem categoria') ?></span>
                                    </td>

                                    <td><strong><?= number_format((float) $produto['preco'], 2, ',', '.') ?> €</strong></td>

                                    <td>
                                        <?php if ($stock === 0): ?>
                                            <span class="badge badge-esgotado">0 · Esgotado</span>
                                        <?php elseif ($stock <= 5): ?>
                                            <span class="badge badge-stock-baixo"><?= $stock ?> · Stock baixo</span>
                                        <?php else: ?>
                                            <span class="badge badge-disponivel"><?= $stock ?> un.</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <div style="display:inline-flex; gap:6px; align-items:center;">
                                            <a class="btn btn-primary btn-sm" href="editar_produto.php?id=<?= (int) $produto['id'] ?>">
                                                Editar
                                            </a>

                                            <?php if ((int) $_SESSION['nivel'] === 1): ?>
                                                <form method="post" action="apagar_produto.php"
                                                    onsubmit="return confirm('Apagar este produto?');"
                                                    style="display:inline; margin:0; padding:0; background:none;">
                                                    <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                                    <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                                                    <button type="submit" class="btn btn-danger btn-sm">Apagar</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>

    </main>

    <?php include __DIR__ . '/rodape.php'; ?>

</body>

</html>