
<?php
// Página principal do sistema Barbearia Cuca Beludo
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Sistema de gerenciamento de produtos e estoque da Barbearia Cuca Beludo.">

    <title>Barbearia Cuca Beludo | Controle de Estoque</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- CABEÇALHO -->
    <header class="topo">

        <div class="logo">
            <span>CUCA</span> BELUDO
            <small>BARBEARIA</small>
        </div>

        <span class="painel-label">
            PAINEL ADMINISTRATIVO
        </span>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="container">

        <!-- APRESENTAÇÃO -->
        <section class="boas-vindas">

            <div>
                <p class="subtitulo">GERENCIAMENTO</p>

                <h1>Controle de Produtos</h1>

                <p class="descricao">
                    Gerencie os produtos e acompanhe o estoque da sua barbearia.
                </p>
            </div>

        </section>

        <!-- RESUMO DO ESTOQUE -->
        <section class="resumo">

            <div class="card-resumo">

                <span>Total de produtos cadastrados</span>

                <strong id="totalProdutos">0</strong>

            </div>

            <div class="card-resumo">

                <span>Unidades disponíveis em estoque</span>

                <strong id="totalEstoque">0</strong>

            </div>

        </section>

        <!-- FORMULÁRIO DE CADASTRO -->
        <section class="painel">

            <div class="cabecalho-painel">

                <div>
                    <h2>Cadastrar produto</h2>

                    <p>
                        Preencha as informações abaixo para adicionar um produto.
                    </p>
                </div>

            </div>

            <form id="formProduto">

                <!-- Identificador utilizado na edição -->
                <input type="hidden" id="produtoId">

                <div class="campos">

                    <div class="campo">

                        <label for="nome">
                            Nome do produto
                        </label>

                        <input
                            type="text"
                            id="nome"
                            placeholder="Ex: Pomada modeladora"
                            required
                        >

                    </div>

                    <div class="campo">

                        <label for="preco">
                            Preço (R$)
                        </label>

                        <input
                            type="number"
                            id="preco"
                            step="0.01"
                            min="0.01"
                            placeholder="39.90"
                            required
                        >

                    </div>

                    <div class="campo">

                        <label for="estoque">
                            Quantidade em estoque
                        </label>

                        <input
                            type="number"
                            id="estoque"
                            min="0"
                            step="1"
                            placeholder="15"
                            required
                        >

                    </div>

                </div>

                <div class="acoes-formulario">

                    <button
                        type="submit"
                        id="btnSalvar"
                    >
                        CADASTRAR PRODUTO
                    </button>

                    <button
                        type="button"
                        id="btnCancelar"
                        class="btn-cancelar"
                        hidden
                    >
                        CANCELAR EDIÇÃO
                    </button>

                </div>

            </form>

        </section>

        <!-- LISTAGEM DE PRODUTOS -->
        <section class="painel lista-painel">

            <div class="cabecalho-painel">

                <div>
                    <h2>Produtos cadastrados</h2>

                    <p>
                        Consulte, edite ou exclua os produtos do seu estoque.
                    </p>
                </div>

            </div>

            <div class="tabela-container">

                <table>

                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço</th>
                            <th>Estoque</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody id="listaProdutos">

                        <tr>
                            <td colspan="4">
                                Carregando produtos...
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- RODAPÉ -->
    <footer>

        <p>
            © 2026 Barbearia Cuca Beludo.
            Todos os direitos reservados.
        </p>

    </footer>

    <!-- JAVASCRIPT -->
    <script src="js/script.js"></script>

</body>
</html>
