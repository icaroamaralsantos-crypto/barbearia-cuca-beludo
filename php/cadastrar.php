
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

// Verifica se os dados são válidos
if (
    !is_array($dados) ||
    !isset($dados['nome'], $dados['preco'], $dados['estoque']) ||
    !is_string($dados['nome']) ||
    !is_numeric($dados['preco']) ||
    !is_numeric($dados['estoque'])
) {
    responder(false, 'Preencha os campos corretamente.', 400);
}

// Organiza os dados
$nomeProduto = trim($dados['nome']);
$precoProduto = (float) $dados['preco'];
$estoqueProduto = (float) $dados['estoque'];

// Valida os valores
if (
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

// Lê os produtos existentes
$produtos = lerProdutos();

// Cria o novo produto
$novoProduto = [
    'id' => uniqid(),
    'nome' => $nomeProduto,
    'preco' => $precoProduto,
    'estoque' => (int) $estoqueProduto
];

// Adiciona o produto à lista
$produtos[] = $novoProduto;

// Salva no arquivo JSON
if (salvarProdutos($produtos)) {

    responder(true, 'Produto cadastrado com sucesso!');

} else {

    responder(false, 'Erro ao salvar o produto.', 500);

}

?>
