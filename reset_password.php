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
    <title>Nova password</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #1e293b;
        }

        .container {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .mensagem,
        .erro {
            padding: 10px;
            border-radius: 6px;
            text-align: center;
        }

        .mensagem {
            background: #dcfce7;
            color: #166534;
        }

        .erro {
            background: #fee2e2;
            color: #991b1b;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Nova password</h1>

        <?php if ($erro !== ''): ?>

            <p class="erro"><?= e($erro) ?></p>

        <?php elseif ($mensagem !== ''): ?>

            <p class="mensagem"><?= e($mensagem) ?></p>

            <a href="login.php">Iniciar sessão</a>

        <?php else: ?>

            <form method="post">

                <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                <input type="hidden" name="token" value="<?= e($token) ?>">

                <label for="password">Nova password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    required>

                <label for="confirmar">Confirmar password</label>
                <input
                    type="password"
                    id="confirmar"
                    name="confirmar"
                    minlength="8"
                    required>

                <button type="submit">Alterar password</button>

            </form>

        <?php endif; ?>

    </div>

</body>

</html>