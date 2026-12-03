
<?php

header('Content-Type: application/json; charset=utf-8');

require_once 'conexao.php';

// Função para enviar respostas JSON
function responder($sucesso, $mensagem, $status = 200) {

    http_response_code($status);

    echo json_encode([
        'sucesso' => $sucesso,
        'mensagem' => $mensagem
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

// Verifica se o método utilizado é POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 'Método não permitido.', 405);
}

// Recebe os dados enviados pelo JavaScript
$dados = json_decode(file_get_contents('php://input'), true);

// Verifica os dados recebidos
if (
    !is_array($dados) ||
    !isset($dados['id'], $dados['nome'], $dados['preco'], $dados['estoque']) ||
    !is_string($dados['id']) ||
    !is_string($dados['nome']) ||
    !is_numeric($dados['preco']) ||
    !is_numeric($dados['estoque'])
) {
    responder(false, 'Dados inválidos.', 400);
}

// Organiza os dados
$idProduto = $dados['id'];
$nomeProduto = trim($dados['nome']);
$precoProduto = (float) $dados['preco'];
$estoqueProduto = (float) $dados['estoque'];

// Valida os valores
if (
    $idProduto === '' ||
    $nomeProduto === '' ||
    strlen($nomeProduto) > 100 ||
    !is_finite($precoProduto) ||
    !is_finite($estoqueProduto) ||
    $precoProduto <= 0 ||
    $estoqueProduto < 0 ||
    floor($estoqueProduto) != $estoqueProduto
) {
    responder(false, 'Preencha os campos corretamente.', 400);
}

// Busca os produtos cadastrados
$produtos = lerProdutos();
$encontrado = false;

// Localiza e atualiza o produto
foreach ($produtos as &$produto) {

    if (isset($produto['id']) && $produto['id'] === $idProduto) {

        $produto['nome'] = $nomeProduto;
        $produto['preco'] = $precoProduto;
        $produto['estoque'] = (int) $estoqueProduto;

        $encontrado = true;
        break;
    }
}

unset($produto);

// Verifica se o produto foi encontrado
if (!$encontrado) {
    responder(false, 'Produto não encontrado.', 404);
}

// Salva as alterações
if (salvarProdutos($produtos)) {

    responder(true, 'Produto atualizado com sucesso!');

} else {

    responder(false, 'Erro ao atualizar o produto.', 500);

}

?>
