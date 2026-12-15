<?php require_once __DIR__ . '/funcoes.php'; ?>
<header class="site-header">
    <div class="site-header-inner">
        <a href="catalogo.php" class="site-brand">
            <span class="site-brand-icon" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="3" width="20" height="14" rx="2"></rect>
                    <path d="M8 21h8"></path>
                    <path d="M12 17v4"></path>
                </svg>
            </span>
            <span class="site-brand-text">
                <span class="site-brand-title">Loja de Informática</span>
                <span class="site-brand-sub">Hardware · Portáteis · Periféricos</span>
            </span>
        </a>

        <nav class="menu-principal" aria-label="Navegação principal">
            <a href="catalogo.php" aria-label="Página inicial">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 10.5L12 3l9 7.5"></path>
                    <path d="M5 9.5V20a1 1 0 0 0 1 1h4.5v-6h3v6H18a1 1 0 0 0 1-1V9.5"></path>
                </svg>
                <span>Home</span>
            </a>
            <a href="catalogo.php">Catálogo</a>
            <a href="carrinho.php">Carrinho</a>

            <?php if (isset($_SESSION['user'])): ?>
                <?php if (isset($_SESSION['nivel']) && (int) $_SESSION['nivel'] === 1): ?>
                    <a href="painel.php">Painel</a>
                <?php endif; ?>

                <form method="post" action="logout.php" style="display:inline; margin:0; padding:0; background:none;">
                    <input type="hidden" name="csrf_token" value="<?= e(gerar_token_csrf()) ?>">
                    <button type="submit" class="nav-logout-btn">Terminar sessão</button>
                </form>
            <?php else: ?>
                <a href="login.php">Entrar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
