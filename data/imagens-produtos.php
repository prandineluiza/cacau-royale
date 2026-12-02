<?php
function imagemProdutoCacau(array $produto): string
{
    $porCodigo = [
        'CR-0001' => 'imagens/macarrons img.png',
        'CR-0002' => 'imagens/chocolate.png',
        'CR-0003' => 'imagens/tablete img.png',
        'CR-0004' => 'imagens/colecao royale img.png',
        'CR-0005' => 'imagens/amor em camadas.png',
        'CR-0006' => 'imagens/colecao amore img.png',
        'CR-0007' => 'imagens/sweet img.png',
        'CR-0008' => 'imagens/bella img.png',
        'CR-0009' => 'imagens/gold img.png',
        'CR-0010' => 'imagens/BomBom.png',
        'CR-0011' => 'imagens/diversidade img.png',
        'CR-0012' => 'imagens/explosao img.png',
    ];
    $porNome = [
        'macarrons' => 'imagens/macarrons img.png',
        'caixa - chocolate' => 'imagens/chocolate.png',
        'tablete - flor. negra' => 'imagens/tablete img.png',
        'colecao royale' => 'imagens/colecao royale img.png',
        'amor em camadas' => 'imagens/amor em camadas.png',
        'colecao amore' => 'imagens/colecao amore img.png',
        'sweet royale' => 'imagens/sweet img.png',
        'bella dolce' => 'imagens/bella img.png',
        'gold collection' => 'imagens/gold img.png',
        'bom bom royale' => 'imagens/BomBom.png',
        'diversidade sabo.' => 'imagens/diversidade img.png',
        'explosao merengue' => 'imagens/explosao img.png',
    ];

    $codigo = strtoupper(trim((string) ($produto['codigo'] ?? '')));
    if (isset($porCodigo[$codigo])) {
        return $porCodigo[$codigo];
    }

    $nome = strtolower(trim((string) ($produto['nome_produto'] ?? '')));
    $nome = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nome) ?: $nome;
    if (isset($porNome[$nome])) {
        return $porNome[$nome];
    }

    $imagem = trim((string) ($produto['imagem'] ?? ''));
    if ($imagem !== '' && preg_match('#^https?://#i', $imagem)) {
        return $imagem;
    }
    $caminhoLocal = str_replace('\\', '/', ltrim($imagem, '/'));
    if ($caminhoLocal !== '' && is_file(__DIR__ . '/../' . $caminhoLocal)) {
        return $caminhoLocal;
    }

    return 'imagens/choco-1.png';
}