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
    <title>Administração - Loja de Informática</title>
    <link rel="stylesheet" href="<?= e(asset_url('estilo.css')) ?>">
</head>

<body>
    <?php include __DIR__ . '/cabecalho.php'; ?>

    <main class="pagina-painel">
        <div class="card-box">
            <div class="painel-topo">
                <div>
                    <h1>Área de Administração</h1>
                    <p class="painel-sub">Resumo geral da loja e lista de utilizadores registados</p>
                </div>
                <div class="painel-acoes">
                    <a class="btn btn-secondary" href="painel.php">← Voltar ao painel</a>
                    <a class="btn btn-primary" href="exporta_produtos_pdf.php">
                        Exportar produtos em PDF
                    </a>
                </div>
            </div>

            <h2 style="margin: 8px 0 16px; font-size: 19px;">Estatísticas da loja</h2>
            <section class="admin-cards">
                <article class="admin-card">
                    <span>Total de produtos</span>
                    <strong><?= (int) $total_produtos ?></strong>
                </article>
                <article class="admin-card card-verde">
                    <span>Total de unidades em stock</span>
                    <strong><?= (int) $total_unidades ?></strong>
                </article>
                <article class="admin-card card-ambar">
                    <span>Valor total do stock</span>
                    <strong><?= number_format((float) $valor_stock, 2, ',', '.') ?> €</strong>
                </article>
                <article class="admin-card card-vermelho">
                    <span>Produtos esgotados</span>
                    <strong><?= (int) $produtos_esgotados ?></strong>
                </article>
            </section>

            <h2 style="margin: 8px 0 16px; font-size: 19px;">Lista de utilizadores</h2>
            <div class="tabela-wrap">
                <table class="tabela-moderna">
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
                                <td><strong><?= e($utilizador['nome']) ?></strong></td>
                                <td><?= e($utilizador['username']) ?></td>
                                <td>
                                    <?php if ((int) $utilizador['permit'] === 1): ?>
                                        <span class="badge badge-admin">Administrador</span>
                                    <?php else: ?>
                                        <span class="badge badge-neutro">Utilizador</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/rodape.php'; ?>
</body>

</html>