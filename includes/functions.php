<?php

// exemplo de leitura JSON 
function lerDados($arquivo) {
    $conteudo = file_get_contents($arquivo);
    return json_decode($conteudo, true);
}

// exemplo de escrita em JSON
function salvarDados($arquivo, $dados) {
    $conteudo = json_encode($dados, JSON_PRETTY_PRINT);
    file_put_contents($arquivo, $conteudo);
}

// exemplo de limpeza de dados
function limparDados ($dados) {
    return trim(htmlspecialchars($dados));
}
