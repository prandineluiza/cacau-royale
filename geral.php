<?php
require_once __DIR__ . '/data/admin-auth.php';
require_once __DIR__ . '/data/conexao.php';
require_once __DIR__ . '/data/imagens-produtos.php';

$nomeAdmin = htmlspecialchars($_SESSION['nome'] ?? 'Administrador', ENT_QUOTES, 'UTF-8');
$estatisticas = $conn->query("SELECT COUNT(*) AS total, COALESCE(SUM(ativo = 1), 0) AS ativos FROM produtos")->fetch_assoc();
$estoqueResumo = $conn->query('SELECT COALESCE(SUM(e.quantidade), 0) AS unidades, COALESCE(SUM(p.preco * e.quantidade), 0) AS valor FROM estoque e JOIN produtos p ON p.id_produto = e.id_produto')->fetch_assoc();
$baixoResumo = $conn->query('SELECT COUNT(*) AS total FROM estoque WHERE quantidade <= quantidade_minima')->fetch_assoc();
$produtosBaixos = $conn->query('SELECT p.nome_produto, p.imagem, e.quantidade, e.quantidade_minima FROM estoque e JOIN produtos p ON p.id_produto = e.id_produto WHERE e.quantidade <= e.quantidade_minima ORDER BY e.quantidade ASC LIMIT 3')->fetch_all(MYSQLI_ASSOC);
$produtosValidade = $conn->query('SELECT p.nome_produto, p.imagem, p.data_validade FROM produtos p WHERE p.data_validade BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 120 DAY) ORDER BY p.data_validade ASC LIMIT 3')->fetch_all(MYSQLI_ASSOC);
?>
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
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/padrao.css">
    <title>Tela de Administração</title>
</head>

<body>

    <?php include "./view/header.php"?>

    <div class="bem-vindo">
        <h1>Bom dia, <?= $nomeAdmin ?>.</h1>
        <p>Aqui está o resumo da sua operação hoje.</p>
    </div>

    <div class="cards">
        <div class="card">
            <h1 class="fonte-manrope">PRODUTOS ATIVOS</h1>
            <h2 class="fonte-comorant"><?= (int) $estatisticas['ativos'] ?></h2>
            <h1 class="fonte-manrope">De <?= (int) $estatisticas['total'] ?> cadastrados</h1>
        </div>

        <div class="card">
            <h1 class="fonte-manrope">UNIDADES EM ESTOQUE</h1>
            <h2 class="fonte-comorant"><?= (int) $estoqueResumo['unidades'] ?></h2>
            <h1 class="fonte-manrope">Em todos os produtos</h1>
        </div>

        <div class="card">
            <h1 class="fonte-manrope">ESTOQUE BAIXO</h1>
            <h2 class="fonte-comorant"><?= (int) $baixoResumo['total'] ?></h2>
            <h1 class="fonte-manrope">Precisam de atenção</h1>
        </div>

        <div class="card">
            <h1 class="fonte-manrope">VALOR EM ESTOQUE</h1>
            <h2 class="fonte-comorant">R$ <?= number_format((float) $estoqueResumo['valor'], 2, ',', '.') ?></h2>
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
            <?php foreach ($produtosBaixos as $produto): ?>
            <div class="produto1">
                <div class="produ">
                    <img src="<?= htmlspecialchars(imagemProdutoCacau($produto), ENT_QUOTES, 'UTF-8') ?>" alt="">
                    <h1><?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?></h1>
                </div>
                <h2><?= (int) $produto['quantidade'] ?> unidades / Mínimo <?= (int) $produto['quantidade_minima'] ?></h2>
            </div>
            <?php endforeach; ?>
            <?php if (!$produtosBaixos): ?><p>Não há produtos abaixo do estoque mínimo.</p><?php endif; ?>
        </div>

        <div class="alerta-vali">
            <div class="alerta">
                <div class="aler-vali">
                    <h1>ATENÇÃO NA VALIDADE</h1>
                    <p>Os produtos abaixo estão com validade próxima.</p>
                </div>
                <a href="validades.php">Ver Validades</a>
            </div>
            <?php foreach ($produtosValidade as $produto): ?>
            <div class="produto1">
                <img src="<?= htmlspecialchars(imagemProdutoCacau($produto), ENT_QUOTES, 'UTF-8') ?>" alt="">
                <h1><?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?></h1>
                <h2>Validade: <?= date('d/m/Y', strtotime($produto['data_validade'])) ?></h2>
            </div>
            <?php endforeach; ?>
            <?php if (!$produtosValidade): ?><p>Não há produtos próximos do vencimento.</p><?php endif; ?>
        </div>
    </div>

</body>

</html>
