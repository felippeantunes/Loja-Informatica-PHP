<?php

session_start();

require_once __DIR__ . '/funcoes.php';

$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenCsrf = $_POST['csrf_token'] ?? '';

    if (!validar_token_csrf($tokenCsrf)) {
        http_response_code(400);
        $erro = 'Pedido inválido. Atualiza a página e tenta novamente.';
    } else {

    $email = trim((string) ($_POST['email'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {

        $mensagem = 'Introduz um endereço de email válido.';
    } else {

        require_once __DIR__ . '/ligaBD.php';

        // Procurar a conta associada ao email
        $consulta = $ligacao->prepare(
            'SELECT id, nome, email FROM utilizador WHERE email = ?'
        );

        $consulta->bind_param('s', $email);
        $consulta->execute();

        $conta = $consulta->get_result()->fetch_assoc();
        $consulta->close();

        if ($conta) {

            // Gerar token seguro
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);

            // Definir validade de uma hora
            $atualizar = $ligacao->prepare(
                'UPDATE utilizador
                 SET token_recuperacao = ?,
                     token_expira = DATE_ADD(NOW(), INTERVAL 1 HOUR)
                 WHERE id = ?'
            );

            $atualizar->bind_param('si', $tokenHash, $conta['id']);
            $atualizar->execute();
            $atualizar->close();

            // Criar link de recuperação com URL base configurada e validada
            $link = obter_url_base() . '/reset_password.php?token=' . rawurlencode($token);

            // Preparar email
            require_once __DIR__ . '/email.php';

            $assunto = 'Recuperação de password - Loja de Informática';

            $conteudo = '
                <h2>Olá, ' . e($conta['nome']) . '!</h2>
                <p>Recebemos um pedido para recuperar a tua password.</p>
                <p>Clica no link abaixo para escolher uma nova password:</p>
                <p><a href="' . e($link) . '">Recuperar password</a></p>
                <p>Este link é válido durante uma hora.</p>
                <p>Se não fizeste este pedido, ignora este email.</p>
            ';

            enviarEmail(
                $conta['email'],
                $conta['nome'],
                $assunto,
                $conteudo
            );
        }

        // Mensagem igual exista ou não uma conta
        $mensagem = 'Se o email existir, enviámos instruções.';
    }
    }
}

?>


<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar password - Loja de Informática</title>
    <link rel="stylesheet" href="<?= e(asset_url('estilo.css')) ?>">
</head>

<body class="auth-page">

    <div class="auth-card">

        <h1>Recuperar password</h1>
        <p class="auth-card-sub">
            Introduz o teu endereço de email para solicitar a recuperação da password.
        </p>

        <?php if ($erro !== ''): ?>
            <p class="alerta alerta-erro" style="text-align:center;">
                <?= e($erro) ?>
            </p>
        <?php endif; ?>

        <?php if ($mensagem !== ''): ?>
            <p class="alerta alerta-sucesso" style="text-align:center;">
                <?= e($mensagem) ?>
            </p>
        <?php endif; ?>

        <form method="post">

            <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">

            <div class="campo">
                <label for="email">Endereço de email</label>
                <input type="email" id="email" name="email" maxlength="100" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">
                Recuperar password
            </button>

        </form>

        <p style="text-align:center; margin:20px 0 0; font-size:14px;">
            <a href="login.php">← Voltar ao início de sessão</a>
        </p>

    </div>

</body>

</html>