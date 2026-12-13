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

    <title>Recuperar password</title>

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

        .recuperar-container {
            width: 100%;
            max-width: 400px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            margin-top: 0;
        }

        p {
            line-height: 1.5;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .mensagem {
            padding: 10px;
            background: #dcfce7;
            color: #166534;
            border-radius: 6px;
            text-align: center;
        }

        .erro {
            padding: 10px;
            background: #fee2e2;
            color: #991b1b;
            border-radius: 6px;
            text-align: center;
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

    <div class="recuperar-container">

        <h1>Recuperar password</h1>

        <p>
            Introduz o teu endereço de email para solicitar a recuperação
            da password.
        </p>

        <?php if ($erro !== ''): ?>
            <p class="erro">
                <?= e($erro) ?>
            </p>
        <?php endif; ?>

        <?php if ($mensagem !== ''): ?>
            <p class="mensagem">
                <?= e($mensagem) ?>
            </p>
        <?php endif; ?>

        <form method="post">

            <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">

            <label for="email">Endereço de email</label>

            <input
                type="email"
                id="email"
                name="email"
                maxlength="100"
                required>

            <button type="submit">
                Recuperar password
            </button>

        </form>

        <a href="login.php">Voltar ao início de sessão</a>

    </div>

</body>

</html>