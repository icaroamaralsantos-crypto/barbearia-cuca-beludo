
const formulario = document.getElementById("formProduto");
const listaProdutos = document.getElementById("listaProdutos");

const totalProdutos = document.getElementById("totalProdutos");
const totalEstoque = document.getElementById("totalEstoque");

const produtoId = document.getElementById("produtoId");
const nome = document.getElementById("nome");
const preco = document.getElementById("preco");
const estoque = document.getElementById("estoque");

const btnSalvar = document.getElementById("btnSalvar");
const btnCancelar = document.getElementById("btnCancelar");

const API = "php/";

// CONSULTAR PRODUTOS
async function carregarProdutos() {
    try {
        const resposta = await fetch(API + "listar.php");
        const produtos = await resposta.json();

        listaProdutos.innerHTML = "";
        totalProdutos.textContent = produtos.length;

        let quantidadeTotal = 0;

        if (produtos.length === 0) {
            listaProdutos.innerHTML = `
                <tr>
                    <td colspan="4">
                        Nenhum produto cadastrado.
                    </td>
                </tr>
            `;
        }

        produtos.forEach(produto => {
            quantidadeTotal += Number(produto.estoque);

            const linha = document.createElement("tr");

            const colunaNome = document.createElement("td");
            const colunaPreco = document.createElement("td");
            const colunaEstoque = document.createElement("td");
            const colunaAcoes = document.createElement("td");

            colunaNome.textContent = produto.nome;

            colunaPreco.textContent =
                Number(produto.preco).toLocaleString("pt-BR", {
                    style: "currency",
                    currency: "BRL"
                });

            colunaEstoque.textContent = produto.estoque;

            // BOTÃO EDITAR
            const botaoEditar = document.createElement("button");

            botaoEditar.textContent = "Editar";
            botaoEditar.type = "button";
            botaoEditar.classList.add("btn-editar");

            botaoEditar.addEventListener("click", () => {
                prepararEdicao(produto);
            });

            // BOTÃO EXCLUIR
            const botaoExcluir = document.createElement("button");

            botaoExcluir.textContent = "Excluir";
            botaoExcluir.type = "button";
            botaoExcluir.classList.add("btn-excluir");

            botaoExcluir.addEventListener("click", () => {
                excluirProduto(produto.id);
            });

            colunaAcoes.append(botaoEditar, botaoExcluir);

            linha.append(
                colunaNome,
                colunaPreco,
                colunaEstoque,
                colunaAcoes
            );

            listaProdutos.appendChild(linha);
        });

        totalEstoque.textContent = quantidadeTotal;

    } catch (erro) {
        console.error(erro);

        listaProdutos.innerHTML = `
            <tr>
                <td colspan="4">
                    Erro ao carregar produtos.
                </td>
            </tr>
        `;
    }
}

// CADASTRAR OU EDITAR PRODUTO
formulario.addEventListener("submit", async function(evento) {

    evento.preventDefault();

    const editando = produtoId.value !== "";

    const dados = {
        id: produtoId.value,
        nome: nome.value.trim(),
        preco: preco.value,
        estoque: estoque.value
    };

    btnSalvar.disabled = true;
    btnSalvar.textContent = "SALVANDO...";

    try {
        const endereco = editando
            ? "editar.php"
            : "cadastrar.php";

        const resposta = await fetch(API + endereco, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(dados)
        });

        const resultado = await resposta.json();

        alert(resultado.mensagem);

        if (resultado.sucesso) {
            cancelarEdicao();
            await carregarProdutos();
        }

    } catch (erro) {
        console.error(erro);
        alert("Erro ao salvar o produto.");

    } finally {
        btnSalvar.disabled = false;
        btnSalvar.textContent = produtoId.value
            ? "ATUALIZAR PRODUTO"
            : "CADASTRAR PRODUTO";
    }
});

// PREPARAR EDIÇÃO
function prepararEdicao(produto) {

    produtoId.value = produto.id;
    nome.value = produto.nome;
    preco.value = produto.preco;
    estoque.value = produto.estoque;

    btnSalvar.textContent = "ATUALIZAR PRODUTO";
    btnCancelar.hidden = false;

    formulario.scrollIntoView({
        behavior: "smooth",
        block: "center"
    });
}

// CANCELAR EDIÇÃO
function cancelarEdicao() {

    formulario.reset();
    produtoId.value = "";

    btnSalvar.textContent = "CADASTRAR PRODUTO";
    btnCancelar.hidden = true;
}

btnCancelar.addEventListener("click", cancelarEdicao);

// EXCLUIR PRODUTO
async function excluirProduto(id) {

    const confirmar = confirm(
        "Tem certeza que deseja excluir este produto?"
    );

    if (!confirmar) return;

    try {
        const resposta = await fetch(API + "excluir.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ id: id })
        });

        const resultado = await resposta.json();

        alert(resultado.mensagem);

        if (resultado.sucesso) {
            await carregarProdutos();
        }

    } catch (erro) {
        console.error(erro);
        alert("Erro ao excluir o produto.");
    }
}

// INICIAR SISTEMA
carregarProdutos();
