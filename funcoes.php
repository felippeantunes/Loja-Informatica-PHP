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

function asset_url($ficheiro)
{
    $ficheiro = ltrim((string) $ficheiro, '/');
    $caminho = __DIR__ . '/' . $ficheiro;
    if (is_file($caminho)) {
        return $ficheiro . '?v=' . filemtime($caminho);
    }
    return $ficheiro;
}

function imagem_produto_url($imagem)
{
    if (!is_string($imagem) || trim($imagem) === '') {
        return null;
    }

    $nomeFicheiro = basename($imagem);

    // Ignorar imagem de teste não informática (maçã) sem apagar o ficheiro nem alterar a BD
    $imagensTesteIgnoradas = [
        '40f10d462fb1ebee018d417dea29aa6a.jpg',
    ];
    if (in_array($nomeFicheiro, $imagensTesteIgnoradas, true)) {
        return null;
    }

    $caminhoCompleto = __DIR__ . '/uploads/' . $nomeFicheiro;

    if (!is_file($caminhoCompleto)) {
        return null;
    }

    return 'uploads/' . $nomeFicheiro;
}

function placeholder_categoria_svg($categoria = null, $tamanho = 48)
{
    $cat = mb_strtolower(trim((string) ($categoria ?? '')), 'UTF-8');
    $size = max(20, (int) $tamanho);

    if (str_contains($cat, 'portát') || str_contains($cat, 'portat')) {
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"></rect><path d="M2 20h20"></path><path d="M7 16l-1 4"></path><path d="M17 16l1 4"></path></svg>';
        $label = 'Portáteis';
        $cor = '#2563eb';
    } elseif (str_contains($cat, 'monitor')) {
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"></rect><path d="M8 21h8"></path><path d="M12 17v4"></path></svg>';
        $label = 'Monitores';
        $cor = '#0284c7';
    } elseif (str_contains($cat, 'perif') || str_contains($cat, 'acess')) {
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"></rect><path d="M6 10h.01M10 10h.01M14 10h.01M18 10h.01M8 14h8"></path></svg>';
        $label = 'Periféricos';
        $cor = '#7c3aed';
    } elseif (str_contains($cat, 'armazen') || str_contains($cat, 'ssd') || str_contains($cat, 'disco')) {
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M7 8h10"></path><circle cx="8" cy="16" r="1"></circle><path d="M12 16h5"></path></svg>';
        $label = 'Armazenamento';
        $cor = '#0d9488';
    } elseif (str_contains($cat, 'rede')) {
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="14" width="20" height="6" rx="2"></rect><path d="M6 17h.01M10 17h.01"></path><path d="M8.5 10.5a5 5 0 0 1 7 0"></path><path d="M5 7a10 10 0 0 1 14 0"></path></svg>';
        $label = 'Redes';
        $cor = '#4f46e5';
    } elseif (str_contains($cat, 'impress')) {
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>';
        $label = 'Impressão';
        $cor = '#0891b2';
    } elseif (
        str_contains($cat, 'component') || str_contains($cat, 'processad') ||
        str_contains($cat, 'gráfic') || str_contains($cat, 'ram') ||
        str_contains($cat, 'motherboard') || str_contains($cat, 'fonte') || str_contains($cat, 'caixa')
    ) {
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><path d="M9 1v4M15 1v4M9 19v4M15 19v4M1 9h4M1 15h4M19 9h4M19 15h4"></path></svg>';
        $label = 'Hardware';
        $cor = '#ea580c';
    } else {
        $svg = '<svg width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"></path></svg>';
        $label = 'Informática';
        $cor = '#475569';
    }

    if ($size <= 26) {
        return '<span class="placeholder-mini" style="color:' . $cor . ';" aria-hidden="true">' . $svg . '</span>';
    }

    return '<div class="placeholder-produto" style="color:' . $cor . ';" aria-hidden="true">'
        . '<span class="placeholder-icon-bg">' . $svg . '</span>'
        . '<span class="placeholder-label">' . e($label) . '</span>'
        . '</div>';
}