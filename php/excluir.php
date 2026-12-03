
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

// Verifica o identificador recebido
if (
    !is_array($dados) ||
    !isset($dados['id']) ||
    !is_string($dados['id']) ||
    trim($dados['id']) === ''
) {
    responder(false, 'Identificador inválido.', 400);
}

// Busca os produtos cadastrados
$produtos = lerProdutos();

$quantidadeAnterior = count($produtos);

// Remove o produto pelo identificador
$produtos = array_values(array_filter(
    $produtos,
    function ($produto) use ($dados) {

        return !isset($produto['id']) ||
            $produto['id'] !== $dados['id'];

    }
));

// Verifica se algum produto foi removido
if (count($produtos) === $quantidadeAnterior) {
    responder(false, 'Produto não encontrado.', 404);
}

// Salva a nova lista
if (salvarProdutos($produtos)) {

    responder(true, 'Produto excluído com sucesso!');

} else {

    responder(false, 'Erro ao excluir o produto.', 500);

}

?>
