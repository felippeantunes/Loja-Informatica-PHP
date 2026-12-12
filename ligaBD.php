<?php

$servidor = '127.0.0.1';
$utilizador = 'root';
$senha = '';
$baseDados = 'loja_informatica';
$porta = 3307;

$ligacao = new mysqli($servidor, $utilizador, $senha, $baseDados, $porta);
$ligacao->set_charset('utf8mb4');