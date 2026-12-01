<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cliente</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/cliente.css">
    <link rel="stylesheet" href="css/header-cliente.css">
    <link rel="stylesheet" href="css/footer.css">
</head>

<body>

    <?php include "./view/header-cliente.php"?>

    <div class="comeco">
        <h1>Bom dia, Marina.</h1>
        <p>Que bom ter você por aqui. Acompanhe suas experiências Royale.</p>
    </div>
    <div class="caixas">
        <div class="caixa1">
            <p>PEDIDOS</p>
            <h1>3</h1>
            <P>Ver Histórico</P>
        </div>
        <div class="caixa2">
            <p>BENEFÍCIO</p>
            <h1>Royale</h1>
            <p>Cliente desde 2023</p>
        </div>
    </div>
    <div class="meio">
        <h1>Meus pedidos</h1>
        <a href="">Ver mais</a>
    </div>
     <main class="pedidos">
        <div class="pedido">
            <img src="Imagens/BomBom.png" alt="Macarons">
            <div class="informacoes">
                <h3>Pedido #CR-8924</h3>
                <p>17 abr 2026 <span>•</span> R$ 29,99</p>
            </div>
            <div class="status">
                Entregue
            </div>
        </div>
        <div class="pedido">
            <img src="Imagens/Caixa bom bom.png" alt="Caixa de bombons">
            <div class="informacoes">
                <h3>Pedido #CR-8923</h3>
                <p>25 mar 2026 <span>•</span> R$ 49,99</p>
            </div>
            <div class="status">
            Entregue
            </div>
        </div>
        <div class="pedido">
            <img src="imagens/Barra chocolate.png" alt="Chocolates">
            <div class="informacoes">
                <h3>Pedido #CR-8922</h3>
                <p>10 fev 2026 <span>•</span> R$ 39,99</p>
            </div>
            <div class="status">
                Entregue
            </div>
        </div>
    </main>

<section class="banner">
    <div class="conteudo-banner">
        <h3>Especial para você</h3>
        <h2>Novos sabores esperam por você.</h2>
        <a href="telafestividades.php">Explorar Coleção</a>
    </div>
</section>

<footer class="rodape">
    <div class="conteudo-rodape">
        <div class="marca-rodape">
            <h1>Cacau Royale</h1>
            <h3>UM MIMO EM CADA CHOCOLATE</h3>
            <p>
                Chocolate autorais feitos para transformar momentos em memórias.
            </p>
        </div>
        <div class="links-rodape">
            <h3>DESCOBRA</h3>
            <a href="#">Início</a>
            <a href="#">Sobre nós</a>
            <a href="#">Festividades</a>
            <a href="#">Compras</a>
        </div>
        <div class="atendimento-rodape">
            <h3>ATENDIMENTOS</h3>
            <p>Seg - Sex, 9h às 18h</p>
            <p>(16) 992506-1908</p>
            <a href="#">Fale com a gente</a>
            <a href="#">Encontre uma loja</a>
        </div>
    </div>
    <div class="final-rodape">
        <p>© 2025 CACAU ROYALE</p>
        <div class="politicas-rodape">
            <a href="#">PRIVACIDADE</a>
            <span>-</span>
            <a href="#">TERMOS</a>
            <span>-</span>
            <a href="#">COOKIES</a>
        </div>
    </div>
</footer>
</body>
</html>