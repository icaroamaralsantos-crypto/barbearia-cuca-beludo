
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato | Cuca Beludo</title>
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/contato.css">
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
    <section class="contact-header">
        <p class="subtitle">FALE CONOSCO</p>
        <h1>ENTRE EM CONTATO</h1>
        <p>Tem alguma dúvida ou sugestão? Envie uma mensagem!</p>
    </section>

    <section class="contact-container">

        <div class="contact-info">
            <h2>VAMOS CONVERSAR?</h2>

            <p>
                Estamos sempre disponíveis para ouvir você.
                Entre em contato pelos nossos canais ou envie
                uma mensagem pelo formulário.
            </p>

            <div class="contact-detail">
                <span>LOCALIZAÇÃO</span>
                <p>Consulte nossos canais de atendimento.</p>
            </div>

            <div class="contact-detail">
                <span>ATENDIMENTO</span>
                <p>Entre em contato para mais informações.</p>
            </div>

            <div class="contact-detail">
                <span>BARBEARIA</span>
                <p>CUCA BELUDO</p>
            </div>
        </div>

        <form class="contact-form" id="formContato">

            <h2>ENVIE SUA MENSAGEM</h2>

            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome"
                   placeholder="Digite seu nome" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email"
                   placeholder="Digite seu e-mail" required>

            <label for="assunto">Assunto</label>
            <input type="text" id="assunto" name="assunto"
                   placeholder="Assunto da mensagem" required>

            <label for="mensagem">Mensagem</label>
            <textarea id="mensagem" name="mensagem"
                      placeholder="Escreva sua mensagem..."
                      rows="5" required></textarea>

            <button type="submit">ENVIAR MENSAGEM</button>

            <p id="respostaFormulario"></p>

        </form>

    </section>
</main>

<footer>
    <p>© 2026 Barbearia Cuca Beludo. Todos os direitos reservados.</p>
</footer>

<script src="js/contato.js"></script>
</body>
</html>
