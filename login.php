<?php

session_start();

require_once __DIR__ . '/funcoes.php';

// Verificar se já existe uma sessão iniciada
if (isset($_SESSION['user'])) {

    if (isset($_SESSION['nivel']) && (int) $_SESSION['nivel'] === 1) {
        header('Location: painel.php');
    } else {
        header('Location: catalogo.php');
    }

    exit;
}

// Inicializar o contador de tentativas
if (!isset($_SESSION['tentativas_login'])) {
    $_SESSION['tentativas_login'] = 0;
}

// Inicializar o tempo de bloqueio
if (!isset($_SESSION['bloqueio_login'])) {
    $_SESSION['bloqueio_login'] = 0;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenCsrf = $_POST['csrf_token'] ?? '';

    if (!validar_token_csrf($tokenCsrf)) {
        http_response_code(400);
        $erro = 'Pedido inválido. Atualiza a página e tenta novamente.';
    } else {

    $agora = time();

    // Verificar se o utilizador ainda está bloqueado
    if ($agora < $_SESSION['bloqueio_login']) {

        $erro = 'Demasiadas tentativas. Aguarda alguns minutos.';
    } else {

        // Se o bloqueio já terminou, reiniciar o contador
        if ($_SESSION['bloqueio_login'] > 0) {
            $_SESSION['tentativas_login'] = 0;
            $_SESSION['bloqueio_login'] = 0;
        }

        require_once __DIR__ . '/ligaBD.php';

        $username = trim((string) filter_input(INPUT_POST, 'username'));
        $password = (string) filter_input(INPUT_POST, 'password');

        // Procurar o utilizador na base de dados
        $consulta = $ligacao->prepare(
            'SELECT username, nome, password, permit
             FROM utilizador
             WHERE username = ?'
        );

        $consulta->bind_param('s', $username);
        $consulta->execute();

        $conta = $consulta->get_result()->fetch_assoc();
        $consulta->close();

        // Verificar os dados de acesso
        if ($conta && password_verify($password, $conta['password'])) {

            // Login correto: reiniciar as tentativas
            $_SESSION['tentativas_login'] = 0;
            $_SESSION['bloqueio_login'] = 0;

            session_regenerate_id(true);

            $_SESSION['user'] = $conta['username'];
            $_SESSION['nome'] = $conta['nome'];
            $_SESSION['nivel'] = (int) $conta['permit'];
            $_SESSION['ultima_atividade'] = time();

            if ($_SESSION['nivel'] === 1) {
                header('Location: painel.php', true, 303);
            } else {
                header('Location: catalogo.php', true, 303);
            }

            exit;
        } else {

            // Login incorreto: aumentar contador
            $_SESSION['tentativas_login']++;

            $erro = 'Utilizador ou password inválidos.';

            // Bloquear durante 5 minutos após 5 tentativas
            if ($_SESSION['tentativas_login'] >= 5) {

                $_SESSION['bloqueio_login'] = time() + (5 * 60);

                $erro = 'Demasiadas tentativas. Aguarda alguns minutos.';
            }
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

    <title>Iniciar sessão</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #1e293b;
        }

        .login-container {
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
            margin-bottom: 25px;
        }

        .campo {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #1d4ed8;
        }

        .mensagem {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            background-color: #dcfce7;
            color: #166534;
            text-align: center;
        }

        .erro {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <h1>Iniciar sessão</h1>

        <?php if (isset($_GET['saiu']) && $_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
            <p class="mensagem">Sessão terminada com sucesso.</p>
        <?php endif; ?>

        <?php if (isset($_GET['expirou'])): ?>
            <p class="mensagem erro">A sessão expirou por inatividade.</p>
        <?php endif; ?>

        <?php if ($erro !== ''): ?>
            <p class="mensagem erro">
                <?= e($erro) ?>
            </p>
        <?php endif; ?>

        <form method="post">

            <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">

            <div class="campo">
                <label for="username">Utilizador</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="campo">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" name="enviar">Entrar</button>

        </form>

        <p style="text-align:center; margin-top:20px;">
            <a href="recuperar.php">Esqueci-me da password</a>
        </p>

        <p style="text-align:center;">
            Ainda não tens conta?
            <a href="registo.php">Criar conta</a>
        </p>

    </div>

</body>

</html>