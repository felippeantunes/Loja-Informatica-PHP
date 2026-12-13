<?php require_once __DIR__ . '/funcoes.php'; ?>
<header class="site-header">

    <h1>Loja de Informática</h1>

    <nav class="menu-principal">
        <a href="catalogo.php">Catálogo</a>
        <a href="carrinho.php">Carrinho</a>

        <?php if (isset($_SESSION['user'])): ?>

            <form method="post" action="logout.php" style="display:inline; margin:0; padding:0; background:none;">
                <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                <button type="submit" style="background:none; border:none; padding:0; margin:0; color:inherit; font:inherit; font-weight:bold; cursor:pointer;">Terminar sessão</button>
            </form>

        <?php endif; ?>
    </nav>

</header>