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
    <link rel="stylesheet" href="css/geral.css">
    <link rel="stylesheet" href="css/header-adm.css">
    <title>Tela de Administração</title>
</head>

<body>

    <?php include "./view/header-adm.php"?>

    <div class="bem-vindo">
        <h1>Bom dia, Alice.</h1>
        <p>Aqui está o resumo da sua operação hoje.</p>
    </div>

    <div class="cards">
        <div class="card">
            <h1 class="fonte-manrope">PRODUTOS ATIVOS</h1>
            <h2 class="fonte-comorant">12</h2>
            <h1 class="fonte-manrope">De 15 cadastrados</h1>
        </div>

        <div class="card">
            <h1 class="fonte-manrope">UNIDADES EM ESTOQUE</h1>
            <h2 class="fonte-comorant">92</h2>
            <h1 class="fonte-manrope">Em todos os produtos</h1>
        </div>

        <div class="card">
            <h1 class="fonte-manrope">ESTOQUE BAIXO</h1>
            <h2 class="fonte-comorant">3</h2>
            <h1 class="fonte-manrope">Precisam de atenção</h1>
        </div>

        <div class="card">
            <h1 class="fonte-manrope">VALOR EM ESTOQUE</h1>
            <h2 class="fonte-comorant">R$ 10,6 Mil</h2>
            <h1 class="fonte-manrope">Preço de venda estimado</h1>
        </div>
    </div>

    <div class="atencao">
        <div class="alerta-estoque">
            <div class="alerta">
                <div class="al-escrita">
                    <h1>ATENÇÃO NO ESTOQUE</h1>
                    <p>Os produtos abaixo estão com estoque baixo.</p>
                </div>
                <a href="estoque.php">Ver Estoque</a>
            </div>
            <div class="produto1">
                <div class="produ">
                    <img src="imagens/choco-1.png" alt="">
                    <h1>Macarrons - Tradicionais</h1>
                </div>
                <h2>4 unidades / Mínimo 8</h2>
            </div>
            <div class="produto2">
                <div class="produ">
                    <img src="imagens/choco-2.png" alt="">
                    <h1>Caixa Chocolate - Presente</h1>
                </div>
                <h2>6 unidades / Mínimo 10</h2>
            </div>
            <div class="produto3">
                <div class="produ">
                    <img src="imagens/choco-3.png" alt="">
                    <h1>Tablete - Floresta Negra</h1>
                </div>
                <h2>8 unidades / Mínimo 12</h2>
            </div>
        </div>

        <div class="alerta-vali">
            <div class="alerta">
                <div class="aler-vali">
                    <h1>ATENÇÃO NA VALIDADE</h1>
                    <p>Os produtos abaixo estão com validade próxima.</p>
                </div>
                <a href="validades.php">Ver Validades</a>
            </div>
            <div class="produto1">
                <img src="imagens/choco-6.png" alt="">
                <h1>Coleção Amore</h1>
                <h2>Validade: 10/12/2026</h2>
            </div>
            <div class="produto2">
                <img src="imagens/choco-5.png" alt="">
                <h1>Amor em Camadas</h1>
                <h2>Validade: 12/12/2026</h2>
            </div>
            <div class="produto3">
                <img src="imagens/choco-7.png" alt="">
                <h1>Sweet Royale</h1>
                <h2>Validade: 15/12/2026</h2>
            </div>
        </div>
    </div>

</body>

</html>