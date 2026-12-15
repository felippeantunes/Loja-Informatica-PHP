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

    <!-- Estilos comuns da loja -->
    <link rel="stylesheet" href="estilo.css">

    <style>
        .pagina-produto {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .produto {
            display: flex;
            align-items: flex-start;
            gap: 30px;
            padding: 25px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .imagem,
        .sem-imagem {
            flex: 0 0 40%;
            width: 40%;
            height: 300px;
            object-fit: contain;
            background: #f8fafc;
            border-radius: 8px;
        }

        .sem-imagem {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            text-align: center;
        }

        .detalhes {
            flex: 1;
            min-width: 0;
        }

        .detalhes h1 {
            font-size: 25px;
            color: #17365a;
            margin: 0 0 20px;
        }

        .detalhes p {
            line-height: 1.6;
        }

        .preco {
            font-size: 26px;
            font-weight: bold;
            color: #16a34a;
            margin: 20px 0;
        }

        .disponibilidade {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #dcfce7;
            color: #15803d;
            font-weight: bold;
            font-size: 13px;
        }

        .esgotado {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fee2e2;
            color: #dc2626;
            font-weight: bold;
        }

        input[type="number"] {
            width: 90px;
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-top: 8px;
        }

        button {
            display: block;
            margin-top: 15px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .voltar {
            text-align: center;
            margin: 25px 0;
        }

        .voltar a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .voltar a:hover {
            text-decoration: underline;
        }

        @media (max-width: 650px) {
            .pagina-produto {
                margin: 20px auto;
                padding: 0 12px;
            }

            .produto {
                flex-direction: column;
                padding: 18px;
                gap: 20px;
            }

            .imagem,
            .sem-imagem {
                width: 100%;
                flex: none;
                height: 220px;
            }

            .detalhes h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="pagina-produto">

        <div class="produto">

            <?php if (!empty($produto['imagem'])): ?>

                <img
                    class="imagem"
                    src="uploads/<?= e(basename($produto['imagem'])) ?>"
                    alt="<?= e($produto['nome']) ?>">

            <?php else: ?>

                <div class="sem-imagem">
                    Sem imagem disponível
                </div>

            <?php endif; ?>

            <div class="detalhes">

                <h1><?= e($produto['nome']) ?></h1>

                <p>
                    <strong>Marca:</strong>
                    <?= e($produto['marca']) ?>
                </p>

                <p>
                    <strong>Categoria:</strong>
                    <?= e($produto['categoria'] ?? 'Não definida') ?>
                </p>

                <p><strong>Descrição:</strong></p>

                <p>
                    <?= nl2br(e($produto['descricao'] ?? 'Sem descrição.')) ?>
                </p>

                <p class="preco">
                    <?= number_format((float) $produto['preco'], 2, ',', '.') ?> €
                </p>

                <?php if ((int) $produto['stock'] > 0): ?>

                    <p class="disponibilidade">
                        Disponível: <?= (int) $produto['stock'] ?> unidades
                    </p>

                    <form action="carrinho_acao.php" method="post">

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

                        <label for="quantidade">Quantidade:</label>

                        <br>

                        <input
                            type="number"
                            id="quantidade"
                            name="quantidade"
                            value="1"
                            min="1"
                            max="<?= (int) $produto['stock'] ?>"
                            required>

                        <button type="submit">
                            🛒 Adicionar ao carrinho
                        </button>

                    </form>

                <?php else: ?>

                    <p class="esgotado">Produto esgotado</p>

                <?php endif; ?>

            </div>

        </div>

        <div class="voltar">
            <a href="catalogo.php">← Voltar ao catálogo</a>
        </div>

    </main>

    <?php include __DIR__ . '/chatbot_widget.php'; ?>

</body>

</html>