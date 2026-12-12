<header class="site-header">

    <h1>Loja de Informática</h1>

    <nav class="menu-principal">
        <a href="catalogo.php">Catálogo</a>
        <a href="carrinho.php">Carrinho</a>

        <?php if (isset($_SESSION['user'])): ?>

          
            <a href="logout.php">Terminar sessão</a>

        <?php endif; ?>
    </nav>

</header>