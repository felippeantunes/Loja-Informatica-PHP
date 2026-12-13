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
    <title>Lista de produtos</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 35px 20px;
            color: #1e293b;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #1e293b;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 28px;
        }

        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: none;
        }

        .btn-novo,
        .btn-sair {
            display: inline-block;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .btn-novo {
            background-color: #16a34a;
        }

        .btn-novo:hover {
            background-color: #15803d;
        }

        .btn-admin {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 11px 18px;
            border-radius: 6px;
            font-weight: bold;
            transition: background 0.2s;
        }

        .btn-admin:hover {
            background-color: #1d4ed8;
        }

        .btn-sair {
            background-color: #dc2626;
        }

        .btn-sair:hover {
            background-color: #b91c1c;
        }

        form {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        input,
        select {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
        }

        button {
            background-color: #2563eb;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
        }

        th {
            background-color: #1e3a5f;
            color: white;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        .zero {
            color: red;
            font-weight: bold;
        }

        .stock-baixo {
            color: #d97706;
            font-weight: bold;
        }

        .btn-editar,
        .btn-eliminar {
            display: inline-block;
            color: white;
            padding: 7px 12px;
            border-radius: 5px;
            margin: 2px;
        }

        .btn-editar {
            background-color: #2563eb;
        }

        .btn-editar:hover {
            background-color: #1d4ed8;
        }

        .btn-eliminar {
            background-color: #dc2626;
        }

        .btn-eliminar:hover {
            background-color: #b91c1c;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 18px;
            }

            form {
                flex-direction: column;
                align-items: stretch;
            }

            input,
            select,
            button {
                width: 100%;
            }

            .tabela-responsiva {
                overflow-x: auto;
            }

            table {
                min-width: 750px;
            }
        }
    </style>

    <link rel="stylesheet" href="estilo.css">
</head>

<body>

    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="container">

        <?php if ($mensagem !== ''): ?>
            <p style="background:#d1e7dd; color:#0f5132; padding:12px; border-radius:6px;">
                <?= e($mensagem) ?>
            </p>
        <?php endif; ?>

        <h1>Bem-vindo(a), <?= e($_SESSION['nome']) ?></h1>

        <p>
            <a href="adicionar_produto.php" class="btn-novo">+ Novo produto</a>

            <?php if ((int) $_SESSION['nivel'] === 1): ?>
                <a href="admin.php" class="btn-admin">Administração</a>
            <?php endif; ?>

            <form method="post" action="logout.php" style="display:inline; margin:0; padding:0; background:none;">
                <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                <button type="submit" class="btn-sair" style="background-color:#dc2626; border:none; font-size:inherit; cursor:pointer;">Sair</button>
            </form>
        </p>

        <form method="get" id="filtros">

            <label for="pesquisa">Nome ou marca</label>

            <input type="search" id="pesquisa" name="pesquisa"
                value="<?= e($pesquisa) ?>">
            

            <label for="categoria">Categoria</label>

            <select id="categoria" name="categoria">

                <option value="">Todas</option>

                <?php while ($linha = $categorias->fetch_assoc()): ?>
                    <?php $opcao = $linha['categoria']; ?>

                    <option value="<?= e($opcao) ?>"
                        <?= $opcao === $categoria ? 'selected' : '' ?>>
                        <?= e($opcao) ?>
                    </option>

                <?php endwhile; ?>

            </select>

            <label>
                <input type="checkbox" name="em_stock" <?= $soEmStock ? 'checked' : '' ?>>
                Só em stock
            </label>

            <button type="submit">Pesquisar</button>

            <a href="painel.php">Limpar filtros</a>

        </form>

        <div style="display:flex; justify-content:space-between; align-items:center; margin:15px 0; gap:15px; flex-wrap:wrap;">

    <p style="margin:0;">
        Produtos encontrados: <?= $produtos->num_rows ?>
    </p>

    <div style="display:flex; align-items:center; gap:10px;">
        <label for="ordem">Organizar por:</label>

        <select id="ordem" name="ordem" form="filtros"
            onchange="this.form.submit()">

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
            <p>Nenhum produto encontrado.</p>
        <?php endif; ?>

        <div class="tabela-responsiva">

            <table>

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

                        <?php $stock = (int) $produto['stock']; ?>

                        <tr>

                            <td>
                                <?php if (!empty($produto['imagem'])): ?>

                                    <img src="uploads/<?= e($produto['imagem']) ?>"
                                        alt="Imagem de <?= e($produto['nome']) ?>"
                                        style="width:50px; height:50px; object-fit:cover; border-radius:6px;">

                                <?php else: ?>

                                    <span title="Sem imagem"
                                        style="font-size:24px; color:#94a3b8;">&#128247;</span>

                                <?php endif; ?>
                            </td>

                            <td><?= e($produto['nome']) ?></td>

                            <td><?= e($produto['marca']) ?></td>

                            <td><?= e($produto['categoria'] ?? '---') ?></td>

                            <td><?= number_format((float) $produto['preco'], 2, ',', '.') ?> €</td>


                            <td class="<?= $stock === 0 ? 'zero' : ($stock <= 5 ? 'stock-baixo' : '') ?>">

                                <?= $stock ?>

                                <?php if ($stock === 0): ?>
                                    - Esgotado
                                <?php elseif ($stock <= 5): ?>
                                    ⚠ Stock baixo
                                <?php endif; ?>

                            </td>


                            <td>

                                <a class="btn-editar"
                                    href="editar_produto.php?id=<?= (int) $produto['id'] ?>">
                                    Editar
                                </a>

                                <?php if ((int) $_SESSION['nivel'] === 1): ?>

                                    <form method="post" action="apagar_produto.php"
                                        onsubmit="return confirm('Apagar este produto?');"
                                        style="display:inline; margin:0; padding:0; background:none;">

                                        <input type="hidden" name="id"
                                            value="<?= (int) $produto['id'] ?>">

                                        <input type="hidden" name="csrf_token"
                                            value="<?= e(gerar_token_csrf()) ?>">

                                        <button type="submit" class="btn-eliminar">
                                            Apagar
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </main>

    <?php include __DIR__ . '/rodape.php'; ?>

</body>

</html>