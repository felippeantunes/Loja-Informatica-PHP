
<?php

function guardar_imagem($ficheiro)
{
    // Verificar se o upload foi realizado corretamente
    if (!isset($ficheiro) || $ficheiro['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // Verificar o tamanho máximo: 2 MB
    if ($ficheiro['size'] > 2 * 1024 * 1024) {
        throw new Exception('A imagem não pode ultrapassar 2 MB.');
    }

    // Confirmar que o ficheiro foi enviado por HTTP POST
    if (!is_uploaded_file($ficheiro['tmp_name'])) {
        throw new Exception('Ficheiro inválido.');
    }

    // Verificar o tipo real do ficheiro
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $tipo = finfo_file($finfo, $ficheiro['tmp_name']);
    finfo_close($finfo);

    $extensoes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($extensoes[$tipo])) {
        throw new Exception('Formato de imagem não permitido.');
    }

    // Confirmar que é uma imagem válida
    if (getimagesize($ficheiro['tmp_name']) === false) {
        throw new Exception('O ficheiro não é uma imagem válida.');
    }

    // Criar a pasta de uploads, caso não exista
    $pasta = __DIR__ . '/uploads/';

    if (!is_dir($pasta)) {
        mkdir($pasta, 0755, true);
    }

    // Gerar um nome aleatório e seguro
    $nome = bin2hex(random_bytes(16)) . '.' . $extensoes[$tipo];

    // Guardar a imagem na pasta
    if (!move_uploaded_file($ficheiro['tmp_name'], $pasta . $nome)) {
        throw new Exception('Não foi possível guardar a imagem.');
    }

    return $nome;
}

?>
