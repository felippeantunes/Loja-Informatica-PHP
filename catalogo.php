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

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            background: #f1f5f9;
            color: #263238;
        }

        /* Cabeçalho */
        .site-header {
            background: #17365a;
            color: white;
            padding: 22px 30px;
            margin-bottom: 35px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.12);
        }

        .site-header h1 {
            max-width: 1200px;
            margin: 0 auto;
            font-size: 26px;
            text-align: center;
        }

        .menu-principal {
            max-width: 1200px;
            margin: 15px auto 0;
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .menu-principal a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        .menu-principal a:hover {
            color: #93c5fd;
        }

        /* Área principal */
        .pagina-catalogo {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .cabecalho {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
        }

        .cabecalho h2 {
            font-size: 28px;
            color: #17365a;
            margin: 0;
        }

        /* Carrinho */
        .link-carrinho {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 13px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            white-space: nowrap;
            transition: background 0.2s, transform 0.2s;
        }

        .link-carrinho:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
        }

        /* Total de produtos */
        .total {
            color: #64748b;
            margin: 15px 0 25px;
            font-size: 15px;
        }

        /* Grelha */
        .produtos {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }

        /* Cartão */
        .produto {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 0;
            min-height: 310px;
            padding: 18px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            text-align: center;
            text-decoration: none;
            color: #1e293b;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .produto:hover {
            transform: translateY(-5px);
            box-shadow: 0 9px 22px rgba(0, 0, 0, 0.10);
            border-color: #bfdbfe;
        }

        .produto:focus-visible {
            outline: 3px solid #2563eb;
            outline-offset: 3px;
        }

        /* Imagem */
        .imagem-produto {
            width: 100%;
            height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            background: #f8fafc;
            border-radius: 9px;
        }

        .imagem-produto img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 8px;
        }

        .sem-imagem {
            color: #94a3b8;
            font-size: 14px;
        }

        /* Nome */
        .produto h3 {
            font-size: 16px;
            line-height: 1.4;
            margin: 5px 0 8px;
            color: #1e293b;
        }

        /* Marca */
        .marca {
            color: #64748b;
            font-size: 14px;
            margin: 4px 0 12px;
        }

        /* Preço */
        .preco {
            font-size: 21px;
            font-weight: bold;
            color: #16a34a;
            margin: auto 0 12px;
        }

        /* Disponibilidade */
        .disponivel {
            color: #15803d;
            background: #dcfce7;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin: 0;
        }

        .esgotado {
            color: #dc2626;
            background: #fee2e2;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin: 0;
        }

        /* Paginação */
        .paginacao {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 35px 0;
        }

        .paginacao a,
        .paginacao strong {
            display: inline-block;
            min-width: 40px;
            padding: 11px 14px;
            border-radius: 8px;
            background: white;
            text-decoration: none;
            color: #2563eb;
            text-align: center;
            border: 1px solid #e2e8f0;
        }

        .paginacao a:hover {
            background: #dbeafe;
        }

        .paginacao strong {
            background: #2563eb;
            color: white;
            border-color: #2563eb;
        }

        /* Rodapé */
        .site-footer {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            padding: 20px;
            margin-top: 30px;
        }

        /* Tablets */
        @media (max-width: 900px) {
            .produtos {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* Telemóveis */
        @media (max-width: 550px) {
            .site-header {
                padding: 18px 15px;
            }

            .pagina-catalogo {
                padding: 0 14px;
            }

            .cabecalho {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .cabecalho h2 {
                font-size: 23px;
            }

            .link-carrinho {
                text-align: center;
            }

            .produtos {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .produto {
                min-height: 290px;
            }
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="pagina-catalogo">

        <div class="cabecalho">

            <h2>Catálogo de Produtos</h2>

            <a href="carrinho.php" class="link-carrinho">
                🛒 O meu carrinho (<?= $totalCarrinho ?>)
            </a>

        </div>

        <p class="total">
            Foram encontrados <?= $totalProdutos ?> produtos.
        </p>

        <div class="produtos">

            <?php while ($produto = $resultado->fetch_assoc()): ?>

                <a href="produto.php?id=<?= (int) $produto['id'] ?>"
                    class="produto">

                    <div class="imagem-produto">

                        <?php if (!empty($produto['imagem'])): ?>

                            <img
                                src="uploads/<?= e(basename($produto['imagem'])) ?>"
                                alt="<?= e($produto['nome']) ?>">

                        <?php else: ?>

                            <span class="sem-imagem">Sem imagem</span>

                        <?php endif; ?>

                    </div>

                    <h3><?= e($produto['nome']) ?></h3>

                    <p class="marca"><?= e($produto['marca']) ?></p>

                    <p class="preco">
                        <?= number_format((float) $produto['preco'], 2, ',', '.') ?> €
                    </p>

                    <?php if ((int) $produto['stock'] === 0): ?>

                        <p class="esgotado">Esgotado</p>

                    <?php else: ?>

                        <p class="disponivel">Disponível</p>

                    <?php endif; ?>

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

    <footer class="site-footer">
        Loja de Informática
    </footer>

    <?php include __DIR__ . '/chatbot_widget.php'; ?>

</body>

</html>