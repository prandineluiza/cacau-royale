<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/inicio.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/padrao.css">
    <title>Home</title>
</head>

<body>
    <?php include "./view/header.php"?>
     
    <div class="hero">
        <div class="img-principal">
            <img src="imagens/Img.png" alt="">
        </div>
        <div class="text-principal">
            <h3 class="fonte-nunito">Chocolate que vira memória</h3>
            <h1 class="fonte-comorant">A felicidade pode estar em um simples pedaço dechocolate.</h1>
            <p>Receitas autorais, ingredientes de origem e uma tradição feita à mão. Para transformar pequenos momentos
                em grandes lembranças.</p>
            <div class="bt-principal">
                <button class="btn-1 fonte-comorant">Descobrir Coleção →</button>
                <button class="btn-2 fonte-comorant">Nossa História</button>
            </div>
        </div>
    </div>

    <h3 class="escolhas">Escolhas irresistíveis</h3>

    <div class="favoritos">
        <div class="fav">
            <h1>Favoritos dos Royales</h1>
            <a href="#">Ver todos os chocolates <img src="imagens/Arrow 3.png" alt="Seta"></a>
        </div>

        <div class="itens-favs">
            <div class="item-1">
                <img src="imagens/macarrons img.png" alt="">
                <h3>Artesanais</h3>
                <h2>Macarrons - Tradicionais</h2>
                <h3>R$ 29,99</h3>
                <button class="add-carrinho" data-cart-product data-code="CR-0001" data-name="Macarrons - Tradicionais" data-price="29.99" data-image="imagens/macarrons img.png">Adicionar ao carrinho <img src="imagens/carrinho.png" alt=""></button>
            </div>

            <div class="item-2">
                <img src="imagens/chocolate.png" alt="">
                <h3>Bombons</h3>
                <h2>Caixa Chocolate - Presente</h2>
                <h3>R$ 49,99</h3>
                <button class="add-carrinho" data-cart-product data-code="CR-0002" data-name="Caixa Chocolate - Presente" data-price="49.99" data-image="imagens/chocolate.png">Adicionar ao carrinho <img src="imagens/carrinho.png" alt=""></button>
            </div>

            <div class="item-3">
                <img src="imagens/tablete img.png" alt="">
                <h3>Tabletes</h3>
                <h2>Tablete - Floresta Negra</h2>
                <h3>R$ 39,99</h3>
                <button class="add-carrinho" data-cart-product data-code="CR-0003" data-name="Tablete - Floresta Negra" data-price="39.99" data-image="imagens/tablete img.png">Adicionar ao carrinho <img src="imagens/carrinho.png" alt=""></button>
            </div>
        </div>
    </div>


    <div class="banner">
        <h1 class="fonte-comorant">Neste Natal, espalhe carinho em forma de chocolate!</h1>
        <p>Descubra nossos chocolates feitos para encantar, presentear e tornar cada celebração ainda mais especial.
            Surpreenda quem você ama com um presente cheio de sabor e magia.</p>
        <button class="btn-banner">Explorar Festividades</button>
    </div>

    <div class="frase fonte-comorant">
        <h1>“Às vezes, tudo o que precisamos é de um pequeno gesto de carinho e um pedacinho de chocolate para tornar o
            dia mais doce.”</h1>
    </div>

    <?php include "./view/footer.php"?>
<script src="js/carrinho.js" defer></script>
</body>

</html>
