<?php

$servidor = '127.0.0.1';
$utilizador = 'root';
$senha = '';
$baseDados = 'loja_informatica';
$porta = 3307;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $ligacao = new mysqli($servidor, $utilizador, $senha, $baseDados, $porta);
    $ligacao->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Erro na ligação à base de dados: ' . $e->getMessage());
    http_response_code(503);
    exit('Não foi possível estabelecer ligação à base de dados. Tenta novamente mais tarde.');
}