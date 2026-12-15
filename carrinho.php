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

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 0;
            color: #1e293b;
        }

        h1 {
            text-align: center;
        }

        .carrinho {
            max-width: 1000px;
            margin: 25px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
        }

        .imagem {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        input[type="number"] {
            width: 65px;
            padding: 7px;
        }

        button {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            background: #2563eb;
            font-weight: bold;
        }

        button:hover {
            opacity: 0.9;
        }

        .remover {
            background: #dc2626;
        }

        .totais {
            text-align: right;
            margin-top: 25px;
            line-height: 1.8;
        }

        .botoes {
            margin-top: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .aviso {
            color: #dc2626;
            font-weight: bold;
        }

        .finalizar {
            background: #16a34a;
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
        }

        @media (max-width: 600px) {
            .carrinho {
                padding: 10px;
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }
        }
    </style>
</head>

<body>

    <?php require_once __DIR__ . '/cabecalho.php'; ?>

    <h1>O meu carrinho</h1>

    <div class="carrinho">

        <?php if (!empty($avisos)): ?>

            <?php foreach ($avisos as $aviso): ?>
                <p class="aviso"><?= e($aviso) ?></p>
            <?php endforeach; ?>

        <?php endif; ?>

        <?php if (empty($produtosCarrinho)): ?>

            <p>O teu carrinho está vazio.</p>

            <p>
                <a href="catalogo.php">Continuar a comprar</a>
            </p>

        <?php else: ?>

            <table>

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

                        <tr>

                            <td>
                                <?php if (!empty($produto['imagem'])): ?>

                                    <img
                                        class="imagem"
                                        src="uploads/<?= e(basename($produto['imagem'])) ?>"
                                        alt="<?= e($produto['nome']) ?>">

                                <?php else: ?>

                                    Sem imagem

                                <?php endif; ?>
                            </td>

                            <td>
                                <?= e($produto['nome']) ?>
                            </td>

                            <td>
                                <?= number_format(
                                    (float) $produto['preco'],
                                    2,
                                    ',',
                                    '.'
                                ) ?> €
                            </td>

                            <td>

                                <form
                                    action="carrinho_acao.php"
                                    method="post">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(gerar_token_csrf()) ?>">

                                    <input
                                        type="hidden"
                                        name="acao"
                                        value="atualizar">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $produto['id'] ?>">

                                    <input
                                        type="number"
                                        name="quantidade"
                                        value="<?= (int) $produto['quantidade'] ?>"
                                        min="1"
                                        max="<?= (int) $produto['stock'] ?>"
                                        required>

                                    <button type="submit">
                                        Atualizar
                                    </button>

                                </form>

                            </td>

                            <td>
                                <?= number_format(
                                    (float) $produto['subtotal'],
                                    2,
                                    ',',
                                    '.'
                                ) ?> €
                            </td>

                            <td>

                                <form
                                    action="carrinho_acao.php"
                                    method="post">

                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= e(gerar_token_csrf()) ?>">

                                    <input
                                        type="hidden"
                                        name="acao"
                                        value="remover">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $produto['id'] ?>">

                                    <button
                                        type="submit"
                                        class="remover">

                                        Remover

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

            <div class="totais">

                <p>
                    Subtotal sem IVA:
                    <?= number_format(
                        $totalSemIVA,
                        2,
                        ',',
                        '.'
                    ) ?> €
                </p>

                <p>
                    IVA (23%):
                    <?= number_format(
                        $valorIVA,
                        2,
                        ',',
                        '.'
                    ) ?> €
                </p>

                <h2>
                    Total com IVA:
                    <?= number_format(
                        $totalComIVA,
                        2,
                        ',',
                        '.'
                    ) ?> €
                </h2>

            </div>

            <div class="botoes">

                <a href="catalogo.php">
                    Continuar a comprar
                </a>

                <form
                    action="carrinho_acao.php"
                    method="post">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(gerar_token_csrf()) ?>">

                    <input
                        type="hidden"
                        name="acao"
                        value="esvaziar">

                    <button
                        type="submit"
                        class="remover">

                        Esvaziar carrinho

                    </button>

                </form>

                <?php if ($utilizadorAutenticado): ?>

                    <a href="finalizar_compra.php" class="finalizar">
                        Finalizar compra
                    </a>

                <?php else: ?>

                    <a href="login.php?retorno=carrinho.php"
                        class="finalizar">

                        Iniciar sessão para finalizar a compra

                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

    <?php include __DIR__ . '/chatbot_widget.php'; ?>

</body>

</html>
