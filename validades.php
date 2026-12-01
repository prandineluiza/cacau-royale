<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validades</title>
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/validades.css">
    <link rel="stylesheet" href="css/header-adm.css">
</head>

<body>

    <?php include "./view/header-adm.php"?>

    <section class="secao-validades">

    
    <div class="topo-validades">
        <div class="titulo-validades">
            <h1>Validades</h1>
            <p>Controle os vencimentos e reduza perdas</p>
        </div>

        <div class="dica-gestao">
            <h3>Dica de gestão</h3>
            <p>
                Criar promoções para produtos próximos da validade e evite desperdícios.
            </p>
        </div>
    </div>


    <div class="box-legenda">
        <span class="titulo-legenda">LEGENDA</span>

        <div class="itens-legenda">
            <div class="item-legenda">
                <span class="bolinha vermelho"></span>
                <div class="info-legenda">
                    <strong>Próximo do vencimento</strong>
                    <span>Menos de 60 dias</span>
                </div>
            </div>

            <div class="item-legenda">
                <span class="bolinha verde"></span>
                <div class="info-legenda">
                    <strong>Prazo seguro</strong>
                    <span>Mais de 120 dias</span>
                </div>
            </div>

            <div class="item-legenda">
                <span class="bolinha amarelo"></span>
                <div class="info-legenda">
                    <strong>Atenção</strong>
                    <span>Entre 60 e 120 dias</span>
                </div>
            </div>
        </div>
    </div>


<div class="lista-validades">

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/macarrons img.png" alt="Macarrons">
            <div class="produto-info">
                <h3>Macarrons</h3>
                <span>25 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>25 de nov. de 2026</strong>
            </div>
            <span class="status proximo">PRÓXIMO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/chocolate.png" alt="Caixa - Chocolate">
            <div class="produto-info">
                <h3>Caixa - Chocolate</h3>
                <span>12 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>08 de dez. de 2026</strong>
            </div>
            <span class="status proximo">PRÓXIMO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/tablete img.png" alt="Tablete - Flor. negra">
            <div class="produto-info">
                <h3>Tablete - Flor. negra</h3>
                <span>30 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>19 de dez. de 2026</strong>
            </div>
            <span class="status atencao">ATENÇÃO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/colecao royale img.png" alt="Coleção Royale">
            <div class="produto-info">
                <h3>Coleção Royale</h3>
                <span>4 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>12 de jan. de 2027</strong>
            </div>
            <span class="status atencao">ATENÇÃO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/amor em camadas.png" alt="Amor em camadas">
            <div class="produto-info">
                <h3>Amor em camadas</h3>
                <span>8 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>28 de jan. de 2027</strong>
            </div>
            <span class="status atencao">ATENÇÃO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/colecao amore img.png" alt="Coleção Amore">
            <div class="produto-info">
                <h3>Coleção Amore</h3>
                <span>10 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>15 de fev. de 2027</strong>
            </div>
            <span class="status atencao">ATENÇÃO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/sweet img.png" alt="Sweet Royale">
            <div class="produto-info">
                <h3>Sweet Royale</h3>
                <span>27 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>03 de mar. de 2027</strong>
            </div>
            <span class="status atencao">ATENÇÃO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/bella img.png" alt="Bella Dolce">
            <div class="produto-info">
                <h3>Bella Dolce</h3>
                <span>15 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>22 de mar. de 2027</strong>
            </div>
            <span class="status seguro">SEGURO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/gold img.png" alt="Gold Collection">
            <div class="produto-info">
                <h3>Gold Collection</h3>
                <span>8 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>10 de abr. de 2027</strong>
            </div>
            <span class="status seguro">SEGURO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/bombom img.png" alt="Bom bom Royale">
            <div class="produto-info">
                <h3>Bom bom Royale</h3>
                <span>6 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>29 de abr. de 2027</strong>
            </div>
            <span class="status seguro">SEGURO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/diversidade img.png" alt="Diversidade sabo.">
            <div class="produto-info">
                <h3>Diversidade sabo.</h3>
                <span>9 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>15 de mai. de 2027</strong>
            </div>
            <span class="status seguro">SEGURO</span>
        </div>
    </div>

    <div class="card-produto">
        <div class="produto-esquerda">
            <img src="imagens/explosao img.png" alt="Explosão Merengue">
            <div class="produto-info">
                <h3>Explosão Merengue</h3>
                <span>5 uni.</span>
            </div>
        </div>
        <div class="produto-direita">
            <div class="produto-data">
                <small>DATA DE VALIDADE</small>
                <strong>08 de jun. de 2027</strong>
            </div>
            <span class="status seguro">SEGURO</span>
        </div>
    </div>

</div>


<a href="#" class="botao-ajuda" title="Ajuda">?</a>

</section>
    
</body>
</html>