<?php

session_start();

require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

$mensagem = '';
$erro = '';

$token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));

// Verificar se o token tem o formato esperado
if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
    $erro = 'Link de recuperação inválido ou incompleto.';
} else {

    $tokenHash = hash('sha256', $token);

    // Confirmar se o token existe e ainda está válido
    $consulta = $ligacao->prepare(
        'SELECT id FROM utilizador
         WHERE token_recuperacao = ?
         AND token_expira > NOW()'
    );

    $consulta->bind_param('s', $tokenHash);
    $consulta->execute();

    $conta = $consulta->get_result()->fetch_assoc();
    $consulta->close();

    if (!$conta) {
        $erro = 'Este link de recuperação é inválido ou expirou.';
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $tokenCsrf = $_POST['csrf_token'] ?? '';

        if (!validar_token_csrf($tokenCsrf)) {
            http_response_code(400);
            $erro = 'Pedido inválido. Atualiza a página e tenta novamente.';
        } else {

        $password = (string) ($_POST['password'] ?? '');
        $confirmar = (string) ($_POST['confirmar'] ?? '');

        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Za-z]/', $password) ||
            !preg_match('/[0-9]/', $password)
        ) {
            $erro = 'A password deve ter pelo menos 8 caracteres, uma letra e um número.';
        } elseif ($password !== $confirmar) {
            $erro = 'As passwords não coincidem.';
        } else {

            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Atualizar a password e inutilizar o token
            $atualizar = $ligacao->prepare(
                'UPDATE utilizador
                 SET password = ?,
                     token_recuperacao = NULL,
                     token_expira = NULL
                 WHERE id = ?
                 AND token_recuperacao = ?
                 AND token_expira > NOW()'
            );

            $atualizar->bind_param(
                'sis',
                $passwordHash,
                $conta['id'],
                $tokenHash
            );

            $atualizar->execute();

            if ($atualizar->affected_rows === 1) {
                $mensagem = 'Password alterada com sucesso. Já podes iniciar sessão.';
            } else {
                $erro = 'Não foi possível alterar a password. Solicita um novo link.';
            }

            $atualizar->close();
        }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova password - Loja de Informática</title>
    <link rel="stylesheet" href="<?= e(asset_url('estilo.css')) ?>">
</head>

<body class="auth-page">

    <div class="auth-card">

        <h1>Nova password</h1>
        <p class="auth-card-sub">Define uma nova palavra-passe para a tua conta</p>

        <?php if ($erro !== ''): ?>

            <p class="alerta alerta-erro" style="text-align:center;"><?= e($erro) ?></p>
            <p style="text-align:center; margin:16px 0 0; font-size:14px;">
                <a href="login.php">← Voltar ao início de sessão</a>
            </p>

        <?php elseif ($mensagem !== ''): ?>

            <p class="alerta alerta-sucesso" style="text-align:center;"><?= e($mensagem) ?></p>
            <p style="text-align:center; margin:16px 0 0;">
                <a href="login.php" class="btn btn-primary" style="width:100%;">Iniciar sessão</a>
            </p>

        <?php else: ?>

            <form method="post">

                <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                <input type="hidden" name="token" value="<?= e($token) ?>">

                <div class="campo">
                    <label for="password">Nova password</label>
                    <input type="password" id="password" name="password" minlength="8" required>
                </div>

                <div class="campo">
                    <label for="confirmar">Confirmar password</label>
                    <input type="password" id="confirmar" name="confirmar" minlength="8" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Alterar password</button>

            </form>

        <?php endif; ?>

    </div>

</body>

</html>