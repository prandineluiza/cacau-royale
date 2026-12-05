
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Festividades - Cacau Royale</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/festividades.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/padrao.css">
</head>
<body>
    
    <?php include "./view/header.php"?>

    <div class="comeco">

        <div class="img1">
            <img src="imagens/chocolate_tamanho_referencia.png" alt="">
        </div>

        <div class="descricao">
            <h3>Celebre com Cacau Royale</h3>

            <h2>Todo momento merece um encanto</h2>

            <p>
                Na Cacau Royale, cada festividade ganha um toque de doçura,
                carinho e elegância. Descubra nossa seleção de chocolates,
                bombons e doces especiais, preparados para transformar cada
                comemoração em uma experiência inesquecível. Seja para
                presentear alguém especial, compartilhar momentos em família
                ou tornar uma data comemorativa ainda mais encantadora,
                temos o doce perfeito para cada ocasião. Porque toda
                celebração merece um toque de chocolate!
            </p>
        </div>

    </div>

    <div class="meio">

        <hr class="linha-horizontal">

        <h3>Encontre o presente ideal</h3>
        <h1>Gestos que ficam na memória</h1>

        <div class="fotos">

            <div class="produto">
                <img src="imagens/Imagem projeto Cacau Show 6.png" alt="">

                <div class="texto">
                    <h2>Felicitações</h2>
                    <p>Presentes para celebrar os momentos bons.</p>
                </div>
            </div>

            <div class="produto">
                <img src="imagens/Imagem projeto Cacau Show 2.jpg" alt="">

                <div class="texto">
                    <h2>Valorização</h2>
                    <p>Você fez parte de um pensamento especial hoje.</p>
                </div>

            </div>

            <div class="produto">
                <img src="imagens/Imagem projeto Cacau Show.jpg" alt="">

                <div class="texto">
                    <h2>Juntos em sintonia</h2>
                    <p>Pequenos pedaços de calma, feitos para dividir em companhia.</p>
                </div>
            </div>

        </div>

    </div>

    <div class="final">

        <h3>Curadoria especial</h3>
        <h1>Para presentear</h1>

        <div class="fotografias">

            <div class="produtos">

                <img src="imagens/Imagem projeto Cacau Show 3.jpg" alt="">

                <div class="frase">
                    <h3>EDIÇÃO LIMITADA</h3>
                </div>

                <h2>Bom Bom Royale</h2>
                <h4>R$ 119,99</h4>

                <button class="add-carrinho" data-cart-product data-code="CR-0010" data-name="Bom Bom Royale" data-price="119.99" data-image="imagens/BomBom.png">Adicionar ao carrinho  <img src="imagens/carrinho.png" alt=""></button>

            </div>

            <div class="produtos">

                <img src="imagens/Imagem projeto Cacau Show 7.jpg" alt="">

                <h2>Diversidade saborosa</h2>
                <h4>R$ 65,99</h4>

                <button class="add-carrinho" data-cart-product data-code="CR-0011" data-name="Diversidade sabo." data-price="65.99" data-image="imagens/diversidade img.png">Adicionar ao carrinho  <img src="imagens/carrinho.png" alt=""></button>

            </div>

            <div class="produtos">

                <img src="imagens/Imagem projeto Cacau Show 4.jpg" alt="">

                <h2>Explosão merengue</h2>
                <h4>R$ 80,00</h4>

                <button class="add-carrinho" data-cart-product data-code="CR-0012" data-name="Explosão Merengue" data-price="80.00" data-image="imagens/explosao img.png">Adicionar ao carrinho  <img src="imagens/carrinho.png" alt=""></button>

            </div>

        </div>

    </div>

    <?php include "./view/footer.php"?>

<script src="js/carrinho.js" defer></script>
</body>
</html>
