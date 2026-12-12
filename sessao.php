
<?php

session_start();

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

// Verificar se existe sessão iniciada
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// Verificar se o utilizador tem permissões de administrador
if (!isset($_SESSION['nivel']) || (int) $_SESSION['nivel'] !== 1) {
    http_response_code(403);
    die('Acesso negado. Não tens permissões para aceder a esta área.');
}

// Verificar inatividade de 15 minutos
$agora = time();
$limite = 15 * 60;

if (isset($_SESSION['ultima_atividade'])
    && $agora - $_SESSION['ultima_atividade'] > $limite) {

    $_SESSION = [];
    session_destroy();

    header('Location: login.php?expirou=1');
    exit;
}

$_SESSION['ultima_atividade'] = $agora;
