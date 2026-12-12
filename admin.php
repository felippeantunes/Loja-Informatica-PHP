<?php
require_once __DIR__ . '/sessao.php';

if ((int) $_SESSION['nivel'] !== 1) {
    $_SESSION['mensagem'] = 'Acesso negado.';
    header('Location: painel.php');
    exit;
}

require_once __DIR__ . '/ligaBD.php';
require_once __DIR__ . '/funcoes.php';

$consulta = $ligacao->prepare("SELECT COUNT(*) AS total FROM produto");
$consulta->execute();
$total_produtos = $consulta->get_result()->fetch_assoc()['total'];

$consulta = $ligacao->prepare("SELECT COALESCE(SUM(stock), 0) AS total FROM produto");
$consulta->execute();
$total_unidades = $consulta->get_result()->fetch_assoc()['total'];

$consulta = $ligacao->prepare("SELECT COALESCE(SUM(preco * stock), 0) AS total FROM produto");
$consulta->execute();
$valor_stock = $consulta->get_result()->fetch_assoc()['total'];

$consulta = $ligacao->prepare("SELECT COUNT(*) AS total FROM produto WHERE stock = 0");
$consulta->execute();
$produtos_esgotados = $consulta->get_result()->fetch_assoc()['total'];

$consulta = $ligacao->prepare("SELECT nome, username, permit FROM utilizador ORDER BY nome");
$consulta->execute();
$resultado_utilizadores = $consulta->get_result();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administração</title>
    <link rel="stylesheet" href="estilo.css">
    <style>
        body.admin-page {
            background: #f1f5f9;
            color: #1e293b;
        }

        .admin-wrap {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .admin-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 26px;
        }

        .admin-top h1 {
            margin: 0;
            font-size: 28px;
            color: #1e3a5f;
        }

        .admin-subtitle {
            margin: 7px 0 0;
            color: #64748b;
        }

        .admin-back {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }

        .admin-back:hover {
            background: #1d4ed8;
        }

        .admin-section {
            margin: 24px 0 12px;
            font-size: 20px;
            color: #1e3a5f;
        }

        .admin-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
        }

        .admin-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .05);
        }

        .admin-card span {
            display: block;
            color: #64748b;
            font-size: 14px;
        }

        .admin-card strong {
            display: block;
            margin-top: 10px;
            font-size: 27px;
            color: #0f172a;
        }

        .admin-table-wrap {
            overflow-x: auto;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .05);
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .admin-table th {
            background: #1e3a5f;
            color: #fff;
            text-align: left;
            padding: 14px 16px;
        }

        .admin-table td {
            padding: 13px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-table tr:last-child td {
            border-bottom: 0;
        }

        .admin-table tbody tr:hover {
            background: #f8fafc;
        }

        .perfil-admin {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 600;
        }

        .perfil-user {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            background: #e2e8f0;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
        }

        @media(max-width:600px) {
            .admin-wrap {
                margin: 22px auto;
                padding: 0 12px
            }

            .admin-top h1 {
                font-size: 24px
            }

            .admin-card strong {
                font-size: 24px
            }
        }
    </style>
</head>

<body class="admin-page">
    <main class="admin-wrap">
        <header class="admin-top">
            <div>
                <h1>Área de Administração</h1>
                <p class="admin-subtitle">Resumo da loja e gestão dos utilizadores</p>
            </div>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a class="admin-back" href="painel.php">Voltar ao painel</a>
                <a class="admin-back" href="exporta_produtos_pdf.php">
                    Exportar produtos em PDF
                </a>
            </div>
        </header>

        <h2 class="admin-section">Estatísticas da loja</h2>
        <section class="admin-cards">
            <article class="admin-card"><span>Total de produtos</span><strong><?= (int) $total_produtos ?></strong></article>
            <article class="admin-card"><span>Total de unidades em stock</span><strong><?= (int) $total_unidades ?></strong></article>
            <article class="admin-card"><span>Valor total do stock</span><strong><?= number_format((float) $valor_stock, 2, ',', '.') ?> €</strong></article>
            <article class="admin-card"><span>Produtos esgotados</span><strong><?= (int) $produtos_esgotados ?></strong></article>
        </section>

        <h2 class="admin-section">Lista de utilizadores</h2>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Username</th>
                        <th>Perfil</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($utilizador = $resultado_utilizadores->fetch_assoc()): ?>
                        <tr>
                            <td><?= e($utilizador['nome']) ?></td>
                            <td><?= e($utilizador['username']) ?></td>
                            <td>
                                <?php if ((int) $utilizador['permit'] === 1): ?>
                                    <span class="perfil-admin">Administrador</span>
                                <?php else: ?>
                                    <span class="perfil-user">Utilizador</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>