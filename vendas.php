<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
        <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/vendas.css">
    <link rel="stylesheet" href="css/header-adm.css">
</head>
<body>

    <?php include "./view/header-adm.php"?>
    
    <div class="comeco">
    <nav>
        <span>PEDIDOS</span>
        <span>CLIENTES</span>
        <span>DATA</span>
        <span>PAGAMENTO</span>
        <span>STATUS</span>
        <span>DETALHES</span>
    </nav>

    <div class="pedido">
        <strong># CR-1084</strong>
        <div class="cliente">
            <strong>Helena Duarte</strong>
            <small>helena@email.com</small>
        </div>
        <span>Hoje, 14:52</span>
        <span>Cartão ****4821</span>
        <span class="status pago">PAGO</span>
        <a href="#">VER PEDIDO ›</a>
    </div>

    <div class="pedido">
        <strong># CR-1083</strong>
        <div class="cliente">
            <strong>Ricardo Nunes</strong>
            <small>ricardo@email.com</small>
        </div>
        <span>Hoje, 12:18</span>
        <span>Pix</span>
        <span class="status pago">PAGO</span>
        <a href="#">VER PEDIDO ›</a>
    </div>

    <div class="pedido">
        <strong># CR-1082</strong>
        <div class="cliente">
            <strong>Beatriz Lima</strong>
            <small>beatriz@email.com</small>
        </div>
        <span>Hoje, 10:08</span>
        <span>Cartão ****1092</span>
        <span class="status pendente">PENDENTE</span>
        <a href="#">VER PEDIDO ›</a>
    </div>

    <div class="pedido">
        <strong># CR-1081</strong>
        <div class="cliente">
            <strong>Marcos Almeida</strong>
            <small>marcos@email.com</small>
        </div>
        <span>Ontem, 18:47</span>
        <span>Débito</span>
        <span class="status pago">PAGO</span>
        <a href="#">VER PEDIDO ›</a>
    </div>

    <div class="pedido">
        <strong># CR-1080</strong>
        <div class="cliente">
            <strong>Camila Freira</strong>
            <small>camila@email.com</small>
        </div>
        <span>Ontem, 14:21</span>
        <span>Cartão ****7430</span>
        <span class="status pago">PAGO</span>
        <a href="#">VER PEDIDO ›</a>
    </div>

    <div class="pedido">
        <strong># CR-1079</strong>
        <div class="cliente">
            <strong>Lucas Martins</strong>
            <small>lucas@email.com</small>
        </div>
        <span>Ontem, 11:36</span>
        <span>Pix</span>
        <span class="status cancelado">CANCELADO</span>
        <a href="#">VER PEDIDO ›</a>
    </div>

    <div class="pedido">
        <strong># CR-1078</strong>
        <div class="cliente">
            <strong>Sofia Ribeiro</strong>
            <small>sofia@email.com</small>
        </div>
        <span>12 abr, 15:10</span>
        <span>Cartão ****3351</span>
        <span class="status pago">PAGO</span>
        <a href="#">VER PEDIDO ›</a>
    </div>
</div>

<div class="informacao">
    <h2>COMERCIAL</h2>
</div>

<div class="meio">
    <h1>Vendas</h1>
    <div class="data">
        <button class="primeiro">7 DIAS</button>
        <button>30 DIAS</button>
        <button>ESTE ANO</button>
    </div>
</div>

<div class="caixas">
        <div class="caixa1">
            <p>FATURAMENTO</p>
            <h1>R$ 1293,60</h1>
            <P>+ 12,4% comparado</P>
        </div>
        <div class="caixa2">
            <p>VENDAS CONCLUIDAS</p>
            <h1>5</h1>
            <p>85,7% de aprovação</p>
        </div>
        <div class="caixa3">
            <p>TICKET MÉDIO</p>
            <h1>R$ 258,72</h1>
            <p>+R$ 18,40 neste período</p>
        </div>
        <div class="caixa4">
            <p>AGUARDANDO PAGAMENTO</p>
            <h1>1</h1>
            <p>Requer acompanhamento</p>
        </div>
    </div>

<div class="dashboard-vendas">
    <section class="card-vendas">
        <div class="cabecalho-vendas">
            <div>
                <h2>Desempenho de vendas</h2>
                <p>Faturamento diário • 7 dias</p>
            </div>
            <div class="total-vendas">
                <span>TOTAL</span>
                <strong>R$ 9.842</strong>
            </div>
        </div>
        <div class="grafico-barras">
            <div class="barra-item">
                <div class="barra" style="height: 42%;"></div>
                <span>SEG</span>
            </div>
            <div class="barra-item">
                <div class="barra" style="height: 55%;"></div>
                <span>TER</span>
            </div>
            <div class="barra-item">
                <div class="barra" style="height: 48%;"></div>
                <span>QUA</span>
            </div>
            <div class="barra-item">
                <div class="barra" style="height: 65%;"></div>
                <span>QUI</span>
            </div>
            <div class="barra-item">
                <div class="barra" style="height: 60%;"></div>
                <span>SEX</span>
            </div>
            <div class="barra-item">
                <div class="barra" style="height: 80%;"></div>
                <span>SAB</span>
            </div>
            <div class="barra-item">
                <div class="barra" style="height: 68%;"></div>
                <span>DOM</span>
            </div>
        </div>
    </section>
    <section class="card-canais">
        <div class="cabecalho-canais">
            <h2>Canais de venda</h2>
            <p>Distribuição no período</p>
        </div>
        <div class="conteudo-canais">
            <div class="grafico-circular">
                <div class="centro-grafico">
                    <strong>72%</strong>
                </div>
            </div>
            <div class="legenda-canais">
            <div class="canal">
                <span>Loja Online</span>
                <strong>R$ 7.086</strong>
                </div>
                <div class="canal">
                <span>Loja Física</span>
                <strong>R$ 2.756</strong>
            </div>
            </div>
        </div>
        <div class="resumo-vendas">
            <p>
            <strong>Loja online em alta.</strong>
             O canal cresceu 18% em relação ao último ano.
            </p>
        </div>
    </section>
</div>
</body>
</html>