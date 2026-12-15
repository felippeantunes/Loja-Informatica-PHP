<?php
require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/upload.php';

$erros = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die('Produto inválido.');
}

// Procurar o produto
$consulta = $ligacao->prepare(
    'SELECT id, nome, marca, categoria, descricao, imagem, preco, stock
     FROM produto
     WHERE id = ?'
);

$consulta->bind_param('i', $id);
$consulta->execute();

$produto = $consulta->get_result()->fetch_assoc();

if (!$produto) {
    die('Produto não encontrado.');
}

// Processar o formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenCsrf = $_POST['csrf_token'] ?? '';

    $nome = trim($_POST['nome'] ?? '');
    $marca = trim($_POST['marca'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = trim($_POST['preco'] ?? '');
    $stock = trim($_POST['stock'] ?? '');

    if (!validar_token_csrf($tokenCsrf)) {
        http_response_code(400);
        $erros[] = 'Pedido inválido. Atualiza a página e tenta novamente.';
    } else {

    // Validar nome
    if (mb_strlen($nome) < 2 || mb_strlen($nome) > 150) {
        $erros[] = 'Nome inválido.';
    }

    // Validar marca
    if (mb_strlen($marca) < 2 || mb_strlen($marca) > 50) {
        $erros[] = 'Marca inválida.';
    }

    // Validar categoria
    if (mb_strlen($categoria) > 50) {
        $erros[] = 'Categoria demasiado longa.';
    }

    // Validar descrição
    if (mb_strlen($descricao) > 1000) {
        $erros[] = 'A descrição pode ter até 1000 caracteres.';
    }

    // Validar preço
    if (
        !preg_match('/\A[0-9]{1,6}(\.[0-9]{1,2})?\z/', $preco)
        || (float) $preco <= 0
    ) {
        $erros[] = 'Preço inválido.';
    }

    // Validar stock
    if (!ctype_digit($stock) || (float) $stock > 2147483647) {
        $erros[] = 'Stock inválido.';
    }

    // Manter a imagem atual se não for enviada outra
    $imagem = $produto['imagem'];
    $novaImagem = null;

    // Guardar nova imagem apenas se não existirem erros de validação
    if (
        $erros === [] &&
        isset($_FILES['imagem']) &&
        $_FILES['imagem']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        try {
            if ($_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Ocorreu um erro no envio da imagem.');
            }

            $novaImagem = guardar_imagem($_FILES['imagem']);

            if ($novaImagem !== null) {
                $imagem = $novaImagem;
            }

        } catch (Exception $erro) {
            $erros[] = $erro->getMessage();
        }
    }

    // Atualizar produto se não existirem erros
    if ($erros === []) {

        $categoria = $categoria === '' ? null : $categoria;
        $descricao = $descricao === '' ? null : $descricao;
        $stock = (int) $stock;
        $preco = (float) $preco;

        $atualizar = $ligacao->prepare(
            'UPDATE produto
             SET nome = ?, marca = ?, categoria = ?, descricao = ?,
                 preco = ?, stock = ?, imagem = ?
             WHERE id = ?'
        );

        $atualizar->bind_param(
            'ssssdisi',
            $nome,
            $marca,
            $categoria,
            $descricao,
            $preco,
            $stock,
            $imagem,
            $id
        );

        $atualizado = false;
        try {
            $atualizado = $atualizar->execute();
        } catch (mysqli_sql_exception $erroBD) {
            error_log('Erro ao atualizar produto: ' . $erroBD->getMessage());
            $atualizado = false;
        }
        $atualizar->close();

        if ($atualizado) {

            // Apagar a imagem antiga apenas depois da atualização
            if (
                $novaImagem !== null &&
                !empty($produto['imagem'])
            ) {
                $imagemAntiga = __DIR__ . '/uploads/' . basename($produto['imagem']);

                if (is_file($imagemAntiga)) {
                    unlink($imagemAntiga);
                }
            }

            $_SESSION['mensagem'] = 'Produto atualizado com sucesso!';
            header('Location: painel.php', true, 303);
            exit;

        } else {

            // Se a atualização falhar, apagar a imagem nova
            if ($novaImagem !== null) {
                $caminhoNovaImagem = __DIR__ . '/uploads/' . basename($novaImagem);

                if (is_file($caminhoNovaImagem)) {
                    unlink($caminhoNovaImagem);
                }
            }

            $erros[] = 'Não foi possível atualizar o produto.';
        }
    }
    }

    // Manter os dados escritos no formulário
    $produto['nome'] = $nome;
    $produto['marca'] = $marca;
    $produto['categoria'] = $categoria;
    $produto['descricao'] = $descricao;
    $produto['preco'] = $preco;
    $produto['stock'] = $stock;
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar produto - Loja de Informática</title>
    <link rel="stylesheet" href="<?= e(asset_url('estilo.css')) ?>">
</head>

<body>
    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="form-card">
        <div class="card-box">

            <div class="painel-topo" style="margin-bottom: 18px;">
                <div>
                    <h1>Editar produto</h1>
                    <p class="painel-sub">Atualiza os dados ou a imagem deste produto</p>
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
                    <input type="text" id="nome" name="nome"
                        value="<?= e($produto['nome']) ?>"
                        minlength="2" maxlength="150" required>
                </div>

                <div class="campo">
                    <label for="marca">Marca</label>
                    <input type="text" id="marca" name="marca"
                        value="<?= e($produto['marca']) ?>"
                        minlength="2" maxlength="50" required>
                </div>

                <div class="campo">
                    <label for="categoria">Categoria</label>
                    <input type="text" id="categoria" name="categoria"
                        value="<?= e($produto['categoria'] ?? '') ?>"
                        maxlength="50">
                </div>

                <div class="campo">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao"
                        maxlength="1000"><?= e($produto['descricao'] ?? '') ?></textarea>
                </div>

                <div class="campo">
                    <label for="preco">Preço (€)</label>
                    <input type="number" id="preco" name="preco"
                        value="<?= e((string) $produto['preco']) ?>"
                        min="0.01" step="0.01" required>
                </div>

                <div class="campo">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock"
                        value="<?= e((string) $produto['stock']) ?>"
                        min="0" step="1" required>
                </div>

                <div class="campo">
                    <label>Imagem atual</label>
                    <?php $urlImagem = imagem_produto_url($produto['imagem'] ?? null); ?>
                    <?php if ($urlImagem !== null): ?>
                        <img
                            src="<?= e($urlImagem) ?>"
                            alt="Imagem atual do produto"
                            style="max-width:150px; max-height:150px; display:block; border-radius:10px; border:1px solid #e2e8f0; padding:6px; background:#f8fafc;">
                    <?php else: ?>
                        <span class="badge badge-neutro">Este produto ainda não tem imagem disponível.</span>
                    <?php endif; ?>
                </div>

                <div class="campo">
                    <label for="imagem">Escolher nova imagem (opcional)</label>
                    <input type="file" id="imagem" name="imagem" accept="image/jpeg,image/png,image/webp">
                </div>

                <button type="submit" class="btn btn-success">Guardar alterações</button>

            </form>

        </div>
    </main>

    <?php include __DIR__ . '/rodape.php'; ?>
</body>

</html>
