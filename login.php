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
    <title>Iniciar sessão - Loja de Informática</title>
    <link rel="stylesheet" href="<?= e(asset_url('estilo.css')) ?>">
</head>

<body class="auth-page">

    <div class="auth-card">

        <h1>Iniciar sessão</h1>
        <p class="auth-card-sub">Acede à tua conta da Loja de Informática</p>

        <?php if (isset($_GET['saiu']) && $_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
            <p class="alerta alerta-sucesso" style="text-align:center;">Sessão terminada com sucesso.</p>
        <?php endif; ?>

        <?php if (isset($_GET['expirou'])): ?>
            <p class="alerta alerta-erro" style="text-align:center;">A sessão expirou por inatividade.</p>
        <?php endif; ?>

        <?php if ($erro !== ''): ?>
            <p class="alerta alerta-erro" style="text-align:center;">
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

            <button type="submit" name="enviar" class="btn btn-primary" style="width:100%;">Entrar</button>

        </form>

        <p style="text-align:center; margin:20px 0 8px; font-size:14px;">
            <a href="recuperar.php">Esqueci-me da password</a>
        </p>

        <p style="text-align:center; margin:0 0 14px; font-size:14px; color:#64748b;">
            Ainda não tens conta?
            <a href="registo.php"><strong>Criar conta</strong></a>
        </p>

        <p style="text-align:center; margin:0; font-size:13.5px;">
            <a href="catalogo.php">← Voltar ao catálogo</a>
        </p>

    </div>

</body>

</html>