
<?php

// Define o retorno como JSON
header('Content-Type: application/json; charset=utf-8');

// Impede que erros PHP sejam misturados à resposta JSON
require_once 'conexao.php';

try {

    // Busca os produtos armazenados
    $produtos = lerProdutos();

    // Converte os dados para JSON
    echo json_encode(
        $produtos,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

} catch (Throwable $erro) {

    http_response_code(500);

    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao consultar os produtos.'
    ]);

}

?>
