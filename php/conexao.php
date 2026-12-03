
<?php

// Caminho do arquivo que armazena os produtos
$caminhoArquivo = __DIR__ . '/../dados/produtos.json';

// Verifica se o arquivo existe
if (!file_exists($caminhoArquivo)) {

    $criado = file_put_contents($caminhoArquivo, '[]');

    if ($criado === false) {
        die('Erro: não foi possível criar o arquivo de produtos.');
    }
}

// FUNÇÃO PARA LER OS PRODUTOS
function lerProdutos() {

    global $caminhoArquivo;

    if (!is_readable($caminhoArquivo)) {
        return [];
    }

    $conteudo = file_get_contents($caminhoArquivo);

    if ($conteudo === false || trim($conteudo) === '') {
        return [];
    }

    $produtos = json_decode($conteudo, true);

    if (!is_array($produtos)) {
        return [];
    }

    return $produtos;
}

// FUNÇÃO PARA SALVAR OS PRODUTOS
function salvarProdutos($produtos) {

    global $caminhoArquivo;

    if (!is_array($produtos)) {
        return false;
    }

    $json = json_encode(
        $produtos,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    if ($json === false) {
        return false;
    }

    $resultado = file_put_contents(
        $caminhoArquivo,
        $json,
        LOCK_EX
    );

    return $resultado !== false;
}

?>
