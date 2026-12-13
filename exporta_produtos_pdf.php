<?php

require_once __DIR__ . '/sessao.php';
require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/vendor/autoload.php';

// Consultar todos os produtos
$consulta = $ligacao->prepare(
    'SELECT id, nome, marca, preco, stock
     FROM produto
     ORDER BY nome ASC'
);

if (!$consulta || !$consulta->execute()) {
    die('Erro ao consultar os produtos.');
}

$resultado = $consulta->get_result();

// Preparar o conteúdo HTML do PDF
$html = '
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        h1 {
            text-align: center;
            color: #1f3b5b;
        }

        p {
            text-align: center;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background-color: #1f3b5b;
            color: white;
            padding: 9px;
            text-align: left;
        }

        td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h1>Loja de Informática</h1>
    <p>Relatório de Produtos</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Produto</th>
                <th>Marca</th>
                <th>Preço</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
';

// Adicionar todos os produtos à tabela
while ($produto = $resultado->fetch_assoc()) {

    $nome = htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8');
    $marca = htmlspecialchars($produto['marca'], ENT_QUOTES, 'UTF-8');
    $preco = number_format((float) $produto['preco'], 2, ',', '.');

    $html .= '
        <tr>
            <td>' . (int) $produto['id'] . '</td>
            <td>' . $nome . '</td>
            <td>' . $marca . '</td>
            <td>' . $preco . ' €</td>
            <td>' . (int) $produto['stock'] . '</td>
        </tr>
    ';
}

$html .= '
        </tbody>
    </table>

</body>
</html>
';

// Gerar o PDF
$opcoes = new \Dompdf\Options();
$opcoes->set('defaultFont', 'DejaVu Sans');

$dompdf = new \Dompdf\Dompdf($opcoes);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Enviar o PDF para o navegador
$dompdf->stream('relatorio_produtos.pdf', [
    'Attachment' => true
]);

$consulta->close();
$ligacao->close();

exit;
