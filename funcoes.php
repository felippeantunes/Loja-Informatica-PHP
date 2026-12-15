<?php

function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function gerar_token_csrf()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validar_token_csrf($token)
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function obter_url_base()
{
    $urlPredefinida = 'http://localhost/loja';
    $url = $urlPredefinida;

    $ficheiroConfig = __DIR__ . '/config_local.php';
    if (is_file($ficheiroConfig)) {
        $config = require $ficheiroConfig;
        if (is_array($config) && isset($config['app_base_url']) && is_string($config['app_base_url'])) {
            $url = trim($config['app_base_url']);
        }
    }

    $partes = parse_url($url);
    $esquema = isset($partes['scheme']) ? strtolower($partes['scheme']) : '';

    if (
        !filter_var($url, FILTER_VALIDATE_URL) ||
        !in_array($esquema, ['http', 'https'], true) ||
        empty($partes['host'])
    ) {
        error_log('URL base configurada inválida; a usar valor predefinido.');
        return $urlPredefinida;
    }

    return rtrim($url, '/');
}

function imagem_produto_url($imagem)
{
    if (!is_string($imagem) || trim($imagem) === '') {
        return null;
    }

    $nomeFicheiro = basename($imagem);
    $caminhoCompleto = __DIR__ . '/uploads/' . $nomeFicheiro;

    if (!is_file($caminhoCompleto)) {
        return null;
    }

    return 'uploads/' . $nomeFicheiro;
}