<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
        <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/estoque.css">
    <link rel="stylesheet" href="css/header-adm.css">
</head>
<body>
    
    <?php include "./view/header-adm.php"?>

    <div class="info">
    <h1>Bom dia, Alice.</h1>
    <h4>Aqui está o resumo da sua operação hoje.</h4>
    </div>
    <hr>
     <div class="botoes">
        <button class="botao" >Todos</button>
        <button class="botao">Estoque alto</button>
        <button class="botao">Estoque baixo</button>
    </div>
    <div>
         <label class="pesquisa">
            <span aria-hidden="true">⌕</span>
            <input type="search" placeholder="Pesquisar produto" aria-label="Pesquisar produto">
        </label>
    </div>
    <div class="lista-estoque">
   <div class="card-estoque">

    <!-- Parte superior -->
    <div class="produto-topo">

        <img src="imagens/Rectangle 53.png" class="produto-img">

        <div class="produto-info">
            <h2>Tablete - Floresta Negra</h2>

            <p class="codigo">CR-0003</p>

            <p class="quantidade">4 unidades</p>
        </div>

        <span class="status">Baixo</span>

    </div>

    <!-- Barra de estoque -->
    <div class="barra-container">
        <input type="range" min="0" max="30" value="4">
    </div>

    <!-- Parte inferior -->
    <div class="produto-rodape">

        <p class="estoque-minimo">
            Estoque mínimo: 12
        </p>

        <div class="controles">

            <button class="btn-menos">−</button>

            <button class="btn-mais">+</button>

            <button class="btn-editar">EDITAR</button>

        </div>

    </div>

</div>
   <div class="card-estoque">

    <!-- Parte superior -->
    <div class="produto-topo">

        <img src="imagens/image 21.png" class="produto-img">

        <div class="produto-info">
            <h2>Bella Dolce</h2>

            <p class="codigo">CR-0008</p>

            <p class="quantidade">4 unidades</p>
        </div>

        <span class="status">Baixo</span>

    </div>

    <!-- Barra de estoque -->
    <div class="barra-container">
        <input type="range" min="0" max="30" value="4">
    </div>

    <!-- Parte inferior -->
    <div class="produto-rodape">

        <p class="estoque-minimo">
            Estoque mínimo: 12
        </p>

        <div class="controles">

            <button class="btn-menos">−</button>

            <button class="btn-mais">+</button>

            <button class="btn-editar">EDITAR</button>

        </div>

    </div>

</div>
   <div class="card-estoque">

    <!-- Parte superior -->
    <div class="produto-topo">

        <img src="imagens/image 24 (1).png" class="produto-img">

        <div class="produto-info">
            <h2>Explosão Merengue</h2>

            <p class="codigo">CR-0012</p>

            <p class="quantidade">4 unidades</p>
        </div>

        <span class="status">Baixo</span>

    </div>

    <!-- Barra de estoque -->
    <div class="barra-container">
        <input type="range" min="0" max="30" value="4">
    </div>

    <!-- Parte inferior -->
    <div class="produto-rodape">

        <p class="estoque-minimo">
            Estoque mínimo: 12
        </p>

        <div class="controles">

            <button class="btn-menos">−</button>

            <button class="btn-mais">+</button>

            <button class="btn-editar">EDITAR</button>

        </div>

    </div>

</div>
   <div class="card-estoque">

    <!-- Parte superior -->
    <div class="produto-topo">

        <img src="imagens/image 23.png" class="produto-img">

        <div class="produto-info">
            <h2>Sweet Royale</h2>

            <p class="codigo">CR-0007</p>

            <p class="quantidade">4 unidades</p>
        </div>

        <span class="status">Baixo</span>

    </div>

    <!-- Barra de estoque -->
    <div class="barra-container">
        <input type="range" min="0" max="30" value="4">
    </div>

    <!-- Parte inferior -->
    <div class="produto-rodape">

        <p class="estoque-minimo">
            Estoque mínimo: 12
        </p>

        <div class="controles">

            <button class="btn-menos">−</button>

            <button class="btn-mais">+</button>

            <button class="btn-editar">EDITAR</button>

        </div>

    </div>

</div>
   <div class="card-estoque">

    <!-- Parte superior -->
    <div class="produto-topo">

        <img src="imagens/Rectangle 53 (1).png" class="produto-img">

        <div class="produto-info">
            <h2>Macarrons</h2>

            <p class="codigo">CR-0001</p>

            <p class="quantidade">4 unidades</p>
        </div>

        <span class="status">Baixo</span>

    </div>

    <!-- Barra de estoque -->
    <div class="barra-container">
        <input type="range" min="0" max="30" value="4">
    </div>

    <!-- Parte inferior -->
    <div class="produto-rodape">

        <p class="estoque-minimo">
            Estoque mínimo: 12
        </p>

        <div class="controles">

            <button class="btn-menos">−</button>

            <button class="btn-mais">+</button>

            <button class="btn-editar">EDITAR</button>

        </div>

    </div>

</div>
   <div class="card-estoque">

    <!-- Parte superior -->
    <div class="produto-topo">

        <img src="imagens/image 62.png" class="produto-img">

        <div class="produto-info">
            <h2>Coleção Royale</h2>

            <p class="codigo">CR-0004</p>

            <p class="quantidade">4 unidades</p>
        </div>

        <span class="status">Baixo</span>

    </div>

    <!-- Barra de estoque -->
    <div class="barra-container">
        <input type="range" min="0" max="30" value="4">
    </div>

    <!-- Parte inferior -->
    <div class="produto-rodape">

        <p class="estoque-minimo">
            Estoque mínimo: 12
        </p>

        <div class="controles">

            <button class="btn-menos">−</button>

            <button class="btn-mais">+</button>

            <button class="btn-editar">EDITAR</button>

        </div>

    </div>

</div>
</div>
</body>
</html>