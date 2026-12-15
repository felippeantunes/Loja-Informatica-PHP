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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar produto - Loja de Informática</title>
    <link rel="stylesheet" href="<?= e(asset_url('estilo.css')) ?>">
</head>

<body>
    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="form-card">
        <div class="card-box">

            <div class="painel-topo" style="margin-bottom: 18px;">
                <div>
                    <h1>Adicionar produto</h1>
                    <p class="painel-sub">Preenche os dados para publicar um novo artigo</p>
                </div>
                <a href="painel.php" class="btn btn-secondary btn-sm">← Voltar ao painel</a>
            </div>

            <?php if ($erros !== []): ?>
                <ul class="alerta-lista">
                    <?php foreach ($erros as $erro): ?>
                        <li><?= e($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">

                <div class="campo">
                    <label for="nome">Nome</label>
                    <input type="text" id="nome" name="nome" minlength="2" maxlength="150" required>
                </div>

                <div class="campo">
                    <label for="marca">Marca</label>
                    <input type="text" id="marca" name="marca" minlength="2" maxlength="50" required>
                </div>

                <div class="campo">
                    <label for="categoria">Categoria (opcional)</label>
                    <input type="text" id="categoria" name="categoria" maxlength="50">
                </div>

                <div class="campo">
                    <label for="descricao">Descrição (opcional)</label>
                    <textarea id="descricao" name="descricao" maxlength="1000" rows="4"></textarea>
                </div>

                <div class="campo">
                    <label for="imagem">Imagem do produto (opcional)</label>
                    <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="campo">
                    <label for="preco">Preço (€)</label>
                    <input type="number" id="preco" name="preco" min="0.01" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" min="0" step="1" required>
                </div>

                <button type="submit" class="btn btn-success">Adicionar produto</button>

            </form>

        </div>
    </main>

    <?php include __DIR__ . '/rodape.php'; ?>
</body>

</html>