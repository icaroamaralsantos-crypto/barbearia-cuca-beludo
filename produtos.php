
<?php
require_once 'php/conexao.php';
$produtos = lerProdutos();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos | Cuca Beludo</title>
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/produtos.css">
</head>
<body>

<header>
    <nav class="navbar">
        <a href="index.php" class="logo">CUCA <span>BELUDO</span></a>

        <ul class="menu">
            <li><a href="index.php">Início</a></li>
            <li><a href="produtos.php">Produtos</a></li>
            <li><a href="contato.php">Contato</a></li>
            <li><a href="admin.php" class="admin-link">Administração</a></li>
        </ul>
    </nav>
</header>

<main>
    <section class="products-header">
        <p class="subtitle">NOSSA SELEÇÃO</p>
        <h1>PRODUTOS</h1>
        <p>Encontre produtos para cuidar do seu estilo.</p>
    </section>

    <section class="products-container">

        <?php if (count($produtos) > 0): ?>

            <div class="products-grid">

                <?php foreach ($produtos as $produto): ?>

                    <article class="product-card">
                        <div class="product-icon">CB</div>

                        <div class="product-info">
                            <h2>
                                <?= htmlspecialchars($produto['nome'], ENT_QUOTES, 'UTF-8') ?>
                            </h2>

                            <p class="product-price">
                                R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?>
                            </p>

                            <p class="product-stock">
                                <?= (int)$produto['estoque'] > 0
                                    ? 'Disponível'
                                    : 'Produto indisponível' ?>
                            </p>
                        </div>
                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-products">
                <h2>Nenhum produto cadastrado</h2>
                <p>Em breve teremos novidades por aqui.</p>
            </div>

        <?php endif; ?>

    </section>
</main>

<footer>
    <p>© 2026 Barbearia Cuca Beludo. Todos os direitos reservados.</p>
</footer>

</body>
</html>
