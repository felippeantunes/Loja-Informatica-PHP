<?php
require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

$pesquisa = trim($_GET['pesquisa'] ?? '');
$categoria = $_GET['categoria'] ?? '';
$soEmStock = isset($_GET['em_stock']);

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

$sql = 'SELECT id, nome, marca, categoria, descricao, imagem, preco, stock FROM produto';

if ($condicoes !== []) {
    $sql .= ' WHERE ' . implode(' AND ', $condicoes);
}

$sql .= ' ORDER BY nome';

$consulta = $ligacao->prepare($sql);
$consulta->execute($parametros);
$produtos = $consulta->get_result();

if (isset($_GET['eliminado']) && $_GET['eliminado'] == 1) {
    echo '<p style="color: green; font-weight: bold;">Produto eliminado com sucesso!</p>';
}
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
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        h1 {
            color: #243447;
            margin-bottom: 25px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        form {
            background: transparent;
            padding: 0;
            border-radius: 0;
            margin: 0;
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
        }

        input,
        select,
        button {
            padding: 9px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background-color: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: #243447;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #f1f5f9;
        }

        .zero {
            color: red;
            font-weight: bold;
        }


        .novo-produto {
            display: inline-block;
            background-color: #16a34a;
            color: white;
            padding: 12px 22px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .novo-produto:hover {
            background-color: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.20);
        }

        .novo-produto:active {
            transform: translateY(1px);
        }

        .btn-sair {
            display: inline-block;
            background-color: #dc2626;
            color: white;
            padding: 12px 22px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            margin-left: 10px;
        }

        .btn-sair:hover {
            background-color: #b91c1c;
            text-decoration: none;
        }

        .novo-produto:hover {
            background-color: #15803d;
            text-decoration: none;
        }

        .btn-editar {
            background-color: #2563eb;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            margin-right: 5px;
        }

        .btn-editar:hover {
            background-color: #1d4ed8;
        }

        .btn-eliminar {
            background-color: #dc2626;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-eliminar:hover {
            background-color: #b91c1c;
        }

        .pagina {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .tabela-responsiva {
            width: 100%;
            overflow-x: auto;
        }

        table {
            min-width: 800px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .pagina {
                width: 100%;
            }

            form {
                flex-direction: column;
                align-items: stretch;
            }

            input,
            select,
            button {
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>

<body>
    <div class="pagina">
        <h1>Bem-vindo(a), <?= e($_SESSION['nome']) ?></h1>
        <p>
            <?php if ((int) $_SESSION['nivel'] === 1): ?>
                <a href="adicionar_produto.php" class="novo-produto">
                    + Novo produto
                </a>
            <?php endif; ?>

            <form method="post" action="logout.php" style="display:inline; margin:0; padding:0; background:none;">
                <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                <button type="submit" class="btn-sair" style="background-color:#dc2626; border:none; font-size:inherit; cursor:pointer;">Sair</button>
            </form>
        </p>
        <form method="get">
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
            <a href="lista_produtos.php">Limpar filtros</a>
        </form>

        <p>Produtos encontrados: <?= $produtos->num_rows ?></p>

        <?php if ($produtos->num_rows === 0): ?>
            <p>Nenhum produto encontrado.</p>
        <?php endif; ?>
        <div class="tabela-responsiva">
            <table>
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Marca</th>
                        <th>Categoria</th>
                        <th>Descrição</th>
                        <th>Imagem</th>
                        <th>Preço</th>
                        <th>Stock</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($produto = $produtos->fetch_assoc()): ?>
                        <?php $stock = (int) $produto['stock']; ?>
                        <tr>
                            <td><?= e($produto['nome']) ?></td>
                            <td><?= e($produto['marca']) ?></td>
                            <td><?= e($produto['categoria'] ?? '---') ?></td>
                            <td><?= e($produto['descricao'] ?? '---') ?></td>
                            <td>
                                <?php if (!empty($produto['imagem'])): ?>
                                    <img src="<?= e($produto['imagem']) ?>"
                                        alt="Imagem do produto"
                                        width="70">
                                <?php else: ?>
                                    Sem imagem
                                <?php endif; ?>
                            </td>

                            <td><?= number_format((float) $produto['preco'], 2, ',', '.') ?> €</td>

                            <td class="<?= $stock === 0 ? 'zero' : '' ?>"><?= $stock ?></td>
                            <td>
                                <?php if ((int) $_SESSION['nivel'] === 1): ?>

                                    <a class="btn-editar"
                                        href="editar_produto.php?id=<?= (int) $produto['id'] ?>">
                                        Editar
                                    </a>

                                    <form method="post" action="eliminar_produto.php"
                                        onsubmit="return confirm('Tem a certeza que deseja eliminar este produto?');">

                                        <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                        <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">

                                        <button type="submit" class="btn-eliminar">Eliminar</button>
                                    </form>

                                <?php else: ?>
                                    Apenas consulta
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>