<?php
require_once __DIR__ . '/data/admin-auth.php';
require_once __DIR__ . '/data/conexao.php';
require_once __DIR__ . '/data/imagens-produtos.php';

$produtos = $conn->query("SELECT p.id_produto, p.nome_produto, p.imagem, p.data_validade, COALESCE(e.quantidade, 0) AS quantidade, DATEDIFF(p.data_validade, CURDATE()) AS dias FROM produtos p LEFT JOIN estoque e ON e.id_produto = p.id_produto ORDER BY p.data_validade ASC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validades</title>
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/validades.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/padrao.css">
</head>
<body>
    <?php include __DIR__ . '/view/header.php' ?>
    <section class="secao-validades">
        <div class="topo-validades">
            <div class="titulo-validades">
                <h1>Validades</h1>
                <p>Controle os vencimentos e reduza perdas.</p>
            </div>
            <div class="dica-gestao">
                <h3>Dica de gestão</h3>
                <p>Crie promoções para produtos próximos da validade e evite desperdícios.</p>
            </div>
        </div>

        <div class="box-legenda">
            <span class="titulo-legenda">LEGENDA</span>
            <div class="itens-legenda">
                <div class="item-legenda"><span class="bolinha vermelho"></span><div class="info-legenda"><strong>Próximo do vencimento</strong><span>Menos de 60 dias</span></div></div>
                <div class="item-legenda"><span class="bolinha amarelo"></span><div class="info-legenda"><strong>Atenção</strong><span>Entre 60 e 120 dias</span></div></div>
                <div class="item-legenda"><span class="bolinha verde"></span><div class="info-legenda"><strong>Prazo seguro</strong><span>Mais de 120 dias</span></div></div>
            </div>
        </div>

        <div class="lista-validades">
            <?php if (!$produtos): ?>
                <p class="vazio-admin">Nenhum produto cadastrado.</p>
            <?php endif; ?>
            <?php foreach ($produtos as $produto):
                $dias = (int) $produto['dias'];
                $classe = $dias < 60 ? 'proximo' : ($dias <= 120 ? 'atencao' : 'seguro');
                $rotulo = $dias < 0 ? 'VENCIDO' : ($dias < 60 ? 'PRÓXIMO' : ($dias <= 120 ? 'ATENÇÃO' : 'SEGURO'));
            ?>
                <article class="card-produto">
                    <div class="produto-esquerda">
                        <img src="<?= htmlspecialchars(imagemProdutoCacau($produto), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="produto-info">
                            <h3><?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <span><?= (int) $produto['quantidade'] ?> uni.</span>
                        </div>
                    </div>
                    <div class="produto-direita">
                        <div class="produto-data"><small>DATA DE VALIDADE</small><strong><?= date('d/m/Y', strtotime($produto['data_validade'])) ?></strong></div>
                        <span class="status <?= $classe ?>"><?= $rotulo ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</body>
</html>
