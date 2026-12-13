<?php

session_start();

require_once __DIR__ . '/funcoes.php';
require_once __DIR__ . '/email.php';

// Se já estiver autenticado, encaminhar conforme o perfil
if (isset($_SESSION['user'])) {
    if (isset($_SESSION['nivel']) && (int) $_SESSION['nivel'] === 1) {
        header('Location: painel.php');
    } else {
        header('Location: catalogo.php');
    }
    exit;
}

$erro = '';
$sucesso = '';

$nome = '';
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenCsrf = $_POST['csrf_token'] ?? '';

    if (!validar_token_csrf($tokenCsrf)) {
        http_response_code(400);
        $erro = 'Pedido inválido. Atualiza a página e tenta novamente.';
    } else {

    require_once __DIR__ . '/ligaBD.php';

    // Receber os dados do formulário
    $nome = trim((string) ($_POST['nome'] ?? ''));
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmarPassword = (string) ($_POST['confirmar_password'] ?? '');

    // Validar o nome
    if (strlen($nome) < 2 || strlen($nome) > 100) {

        $erro = 'O nome deve ter entre 2 e 100 caracteres.';

        // Validar o nome de utilizador
    } elseif (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {

        $erro = 'O utilizador deve ter entre 3 e 20 caracteres, usando apenas letras, números e _.';

        // Validar o email
    } elseif (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $erro = 'Introduz um endereço de email válido.';

        // Validar a password
    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Za-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {

        $erro = 'A password deve ter pelo menos 8 caracteres, uma letra e um número.';

        // Confirmar a password
    } elseif ($password !== $confirmarPassword) {

        $erro = 'As passwords não coincidem.';
    } else {

        // Verificar se o utilizador ou email já existem
        $consulta = $ligacao->prepare(
            'SELECT id FROM utilizador
             WHERE username = ? OR email = ?'
        );

        $consulta->bind_param('ss', $username, $email);
        $consulta->execute();

        $existente = $consulta->get_result()->fetch_assoc();
        $consulta->close();

        if ($existente) {

            $erro = 'Esse nome de utilizador ou email já está registado.';
        } else {

            // Encriptar a password
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            // Criar a nova conta sem permissões de administrador
            $permit = 0;

            $inserir = $ligacao->prepare(
                'INSERT INTO utilizador
                 (nome, username, email, password, permit, data_registo)
                 VALUES (?, ?, ?, ?, ?, NOW())'
            );

            $inserir->bind_param(
                'ssssi',
                $nome,
                $username,
                $email,
                $passwordHash,
                $permit
            );

            if ($inserir->execute()) {

    $assunto = 'Bem-vindo à Loja de Informática';

    $mensagemHtml = '
        <h2>Bem-vindo à Loja de Informática!</h2>
        <p>Olá, ' . e($nome) . '!</p>
        <p>A tua conta foi criada com sucesso.</p>
        <p>Já podes iniciar sessão e consultar o nosso catálogo de produtos.</p>
        <p>Obrigado por te juntares a nós!</p>
        <p><strong>Loja de Informática</strong></p>
    ';

    $emailEnviado = enviarEmail(
        $email,
        $nome,
        $assunto,
        $mensagemHtml
    );

    if ($emailEnviado) {
        $sucesso = 'Registo efetuado com sucesso! Enviámos um email de boas-vindas.';
    } else {
        $sucesso = 'A conta foi criada, mas não foi possível enviar o email de boas-vindas.';
    }

    $nome = '';
    $username = '';
    $email = '';
}
            else {

                $erro = 'Não foi possível criar a conta. Tenta novamente.';
            }

            $inserir->close();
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

    <title>Criar conta</title>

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

        .registo-container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
        }

        .campo {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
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
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .mensagem {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            text-align: center;
        }

        .erro {
            background: #fee2e2;
            color: #991b1b;
        }

        .sucesso {
            background: #dcfce7;
            color: #166534;
        }

        .rodape {
            text-align: center;
            margin-top: 20px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="registo-container">

        <h1>Criar conta</h1>

        <?php if ($erro !== ''): ?>
            <p class="mensagem erro">
                <?= e($erro) ?>
            </p>
        <?php endif; ?>

        <?php if ($sucesso !== ''): ?>
            <p class="mensagem sucesso">
                <?= e($sucesso) ?>
            </p>
        <?php endif; ?>

        <form method="post">

            <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">

            <div class="campo">
                <label for="nome">Nome completo</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    maxlength="100"
                    value="<?= e($nome) ?>"
                    required>
            </div>

            <div class="campo">
                <label for="username">Nome de utilizador</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    minlength="3"
                    maxlength="20"
                    value="<?= e($username) ?>"
                    required>
            </div>

            <div class="campo">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    maxlength="100"
                    value="<?= e($email) ?>"
                    required>
            </div>

            <div class="campo">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    minlength="8"
                    required>
            </div>

            <div class="campo">
                <label for="confirmar_password">Confirmar password</label>
                <input
                    type="password"
                    id="confirmar_password"
                    name="confirmar_password"
                    minlength="8"
                    required>
            </div>

            <button type="submit">
                Criar conta
            </button>

        </form>

        <div class="rodape">
            <a href="login.php">Já tenho conta. Iniciar sessão</a>
        </div>

    </div>

</body>

</html>