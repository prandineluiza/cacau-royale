<?php
require_once __DIR__ . '/data/conexao.php';
require_once __DIR__ . '/data/imagens-produtos.php';

$erroCatalogo = '';
try {
    $resultadoCatalogo = $conn->query(
        'SELECT p.codigo, p.nome_produto, p.preco, p.imagem,
                COALESCE(e.quantidade, 0) AS quantidade
         FROM produtos p
         LEFT JOIN estoque e ON e.id_produto = p.id_produto
         WHERE p.ativo = 1
         ORDER BY p.nome_produto'
    );
    if ($resultadoCatalogo === false) {
        throw new mysqli_sql_exception($conn->error);
    }
    $produtosLoja = $resultadoCatalogo->fetch_all(MYSQLI_ASSOC);
} catch (mysqli_sql_exception $erro) {
    error_log('Falha ao carregar catálogo de compras: ' . $erro->getMessage());
    $erroCatalogo = 'Não foi possível carregar os produtos no momento. Tente novamente mais tarde.';
    $produtosLoja = [];
}
$escapar = static fn($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compras</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/compras.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/padrao.css">
</head>
<body>
    <?php include "./view/header.php"?>


    <div class="caixa compras-hero">
        <div class="caixas">
            <img src="imagens/image 35.png" alt="Caixa de bombons variados">
            <img src="imagens/image 36.png" alt="Caixa de chocolates decorados">
            <img src="imagens/image 37.png" alt="Morangos cobertos com chocolate">
        </div>
        <div class="texto1">
            <h4>Celebre com Cacau Royale</h4>
            <h1>Chocolates</h1>
        </div>
    </div>
    <hr class="separador-compras">
    <div class="botoes">
        <button class="botao" >Todos</button>
        <button class="botao">Bombons</button>
        <button class="botao">Presentes</button>
    </div>
    <div class="itens">
        <?php if ($erroCatalogo !== ''): ?>
            <p role="alert"><?= $escapar($erroCatalogo) ?></p>
        <?php else: ?>
            <?php foreach ($produtosLoja as $produto):
                $imagemProduto = imagemProdutoCacau($produto);
                $disponivel = (int) $produto['quantidade'] > 0;
                $precoProduto = number_format((float) $produto['preco'], 2, '.', '');
            ?>
                <article class="item-1">
                    <img class="doces" src="<?= $escapar($imagemProduto) ?>" alt="<?= $escapar($produto['nome_produto']) ?>">
                    <h3><?= $escapar($produto['codigo']) ?></h3>
                    <h2><?= $escapar($produto['nome_produto']) ?></h2>
                    <h3>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></h3>
                    <?php if ($disponivel): ?>
                        <button class="add-carrinho" data-cart-product data-code="<?= $escapar($produto['codigo']) ?>" data-name="<?= $escapar($produto['nome_produto']) ?>" data-price="<?= $escapar($precoProduto) ?>" data-image="<?= $escapar($imagemProduto) ?>">
                            Adicionar ao carrinho <img src="imagens/image 64.png" alt="">
                        </button>
                    <?php else: ?>
                        <button class="add-carrinho" type="button" disabled>Estoque indisponível</button>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
            <?php if (!$produtosLoja): ?>
                <p>Nenhum produto disponível no momento.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
    
    <?php include "./view/footer.php"?>
    
<script src="js/carrinho.js" defer></script>
</body>

</html>
