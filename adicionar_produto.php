<?php
require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/upload.php';


$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenCsrf = $_POST['csrf_token'] ?? '';

    if (!validar_token_csrf($tokenCsrf)) {
        http_response_code(400);
        $erros[] = 'Pedido inválido. Atualiza a página e tenta novamente.';
    } else {
    $nome = trim((string) filter_input(INPUT_POST, 'nome'));
    $marca = trim((string) filter_input(INPUT_POST, 'marca'));
    $categoria = trim((string) filter_input(INPUT_POST, 'categoria'));
    $descricao = trim((string) filter_input(INPUT_POST, 'descricao'));
    $preco = trim((string) filter_input(INPUT_POST, 'preco'));
    $stock = trim((string) filter_input(INPUT_POST, 'stock'));

    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 150) {
        $erros[] = 'O nome deve ter entre 2 e 150 caracteres.';
    }

    if (mb_strlen($marca) < 2 || mb_strlen($marca) > 50) {
        $erros[] = 'A marca deve ter entre 2 e 50 caracteres.';
    }

    if (mb_strlen($categoria) > 50) {
        $erros[] = 'A categoria pode ter até 50 caracteres.';
    }

    if (mb_strlen($descricao) > 1000) {
        $erros[] = 'A descrição pode ter até 1000 caracteres.';
    }

    if (!preg_match('/\A[0-9]{1,6}(\.[0-9]{1,2})?\z/', $preco) || (float) $preco <= 0) {
        $erros[] = 'O preço deve estar entre 0,01 € e 999 999,99 €, com até duas casas decimais.';
    }

    if (!ctype_digit($stock) || (float) $stock > 2147483647) {
        $erros[] = 'O stock deve ser um número inteiro entre 0 e 2 147 483 647.';
    }

    $imagem = null;

    if ($erros === []) {
        try {
            if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE) {
                $imagem = guardar_imagem($_FILES['imagem']);
            }
        } catch (Exception $erro) {
            $erros[] = $erro->getMessage();
        }
    }

    if ($erros === []) {
        $categoria = $categoria === '' ? null : $categoria;
        $descricao = $descricao === '' ? null : $descricao;
        $stock = (int) $stock;
        $preco = (float) $preco;

        $consulta = $ligacao->prepare(
            'INSERT INTO produto (nome, marca, categoria, descricao, imagem, preco, stock)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );

        $consulta->bind_param(
            'sssssdi',
            $nome,
            $marca,
            $categoria,
            $descricao,
            $imagem,
            $preco,
            $stock
        );

        $inserido = false;
        try {
            $inserido = $consulta->execute();
        } catch (mysqli_sql_exception $erroBD) {
            error_log('Erro ao inserir produto: ' . $erroBD->getMessage());
            $inserido = false;
        }
        $consulta->close();

        if ($inserido) {
            $_SESSION['mensagem'] = 'Produto guardado com sucesso!';

            header('Location: painel.php', true, 303);
            exit;
        }

        if ($imagem !== null) {
            $caminhoImagem = __DIR__ . '/uploads/' . basename($imagem);
            if (is_file($caminhoImagem)) {
                unlink($caminhoImagem);
            }
        }

        $erros[] = 'Não foi possível guardar o produto.';
    }
    }
}

?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Adicionar produto</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 40px;
            color: #1e293b;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            color: #1e293b;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        .campo {
            margin-bottom: 20px;
        }

        .btn-guardar {
            background: #16a34a;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-cancelar {
            display: inline-block;
            margin-left: 10px;
            color: #475569;
            text-decoration: none;
        }

        .erros {
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px 30px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        button[type="submit"] {
            background-color: #16a34a;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button[type="submit"]:hover {
            background-color: #15803d;
            transform: translateY(-2px);
        }

        .voltar {
            display: inline-block;
            margin-top: 12px;
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .voltar:hover {
            text-decoration: underline;
        }

        input {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
            box-sizing: border-box;
            width: 100%;
            outline: none;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
    </style>

    <link rel="stylesheet" href="estilo.css">
</head>


<body>
    <?php include __DIR__ . '/cabecalho.php'; ?>

    <div class="container">

        <h1>Adicionar produto</h1>

        <?php if ($erros !== []): ?>
            <ul class="erros">
                <?php foreach ($erros as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">

            <div class="campo">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome"
                    minlength="2" maxlength="150" required>
            </div>

            <div class="campo">
                <label for="marca">Marca</label>
                <input type="text" id="marca" name="marca"
                    minlength="2" maxlength="50" required>
            </div>

            <div class="campo">
                <label for="categoria">Categoria (opcional)</label>
                <input type="text" id="categoria" name="categoria"
                    maxlength="50">
            </div>
            <div class="campo">
                <label for="descricao">Descrição (opcional)</label>
                <textarea id="descricao" name="descricao"
                    maxlength="1000" rows="4"
                    style="width: 100%; padding: 12px; box-sizing: border-box;"></textarea>
            </div>

            <div class="campo">
                <label for="imagem">Imagem do produto (opcional)</label>
                <input type="file" id="imagem" name="imagem"
                    accept="image/jpeg,image/png,image/webp">
            </div>

            <div class="campo">
                <label for="preco">Preço (€)</label>
                <input type="number" id="preco" name="preco"
                    min="0.01" step="0.01" required>
            </div>

            <div class="campo">
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock"
                    min="0" step="1" required>
            </div>

            <button type="submit">Adicionar produto</button>

        </form>

        <p>
            <a href="painel.php" class="voltar">Voltar ao painel</a>
        </p>

    </div>

    <?php include __DIR__ . '/rodape.php'; ?>
</body>

</html>