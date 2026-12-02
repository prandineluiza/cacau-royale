<?php
require_once __DIR__ . '/data/admin-auth.php';
require_once __DIR__ . '/data/conexao.php';
require_once __DIR__ . '/data/imagens-produtos.php';

$mensagem = $_SESSION['produto_flash'] ?? (isset($_GET['salvo']) ? 'Produto salvo com sucesso.' : '');
unset($_SESSION['produto_flash']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'excluir') {
    $idExcluir = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
    if ($idExcluir) {
        try {
            $conn->begin_transaction();
            $stmt = $conn->prepare('DELETE FROM estoque WHERE id_produto = ?');
            $stmt->bind_param('i', $idExcluir);
            $stmt->execute();
            $stmt->close();
            $stmt = $conn->prepare('DELETE FROM produtos WHERE id_produto = ?');
            $stmt->bind_param('i', $idExcluir);
            $stmt->execute();
            $removido = $stmt->affected_rows > 0;
            $stmt->close();
            $conn->commit();
            $_SESSION['produto_flash'] = $removido ? 'Produto excluído.' : 'Produto não encontrado.';
            header('Location: produtos.php');
            exit;
        } catch (Throwable $falha) {
            $conn->rollback();
            error_log('Falha ao excluir produto: ' . $falha->getMessage());
            $mensagem = 'Não foi possível excluir o produto.';
        }
    }
}

$produtos = $conn->query('SELECT p.id_produto, p.codigo, p.nome_produto, p.preco, p.imagem, p.ativo, COALESCE(e.quantidade, 0) AS quantidade FROM produtos p LEFT JOIN estoque e ON e.id_produto = p.id_produto ORDER BY p.nome_produto')->fetch_all(MYSQLI_ASSOC);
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
    <link rel="stylesheet" href="css/produtos.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/padrao.css">
    <title>Produtos</title>
</head>

<body>

    <?php include "./view/header.php"?>


    <div class="produtos-gerais">
        <div class="text-prod">
            <h1>Produtos</h1>
            <p>Cadastre e gerencie o catálogo da loja</p>
        </div >

    <?php if ($mensagem !== ''): ?>
        <p class="mensagem-admin" role="status"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
        <a href="cadastro-produto.php">+ CADASTRAR PRODUTO</a>
    </div>

    
    
    <div class="tabela">

        <div class="colunas">
            <h3>PRODUTO</h3>
            <div class="status">
                <h3>PREÇO</h3>
                <h3>ESTOQUE</h3>
                <h3>STATUS</h3>
            </div>
            <h3>AÇÕES</h3>
            
        </div>
        <div class="produtos">
           <?php if (!$produtos): ?>
                <p class="vazio-admin">Nenhum produto cadastrado.</p>
           <?php endif; ?>
           <?php foreach ($produtos as $produto): ?>
            <div class="prod">
                <div class="nome-prod">
                    <img src="<?= htmlspecialchars(imagemProdutoCacau($produto), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?>">
                    <div class="cod-nome">
                        <h2><?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><?= htmlspecialchars($produto['codigo'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                </div>
    
                <div class="descricao">
                    <h2>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></h2>
                    <h2><?= (int) $produto['quantidade'] ?> uni.</h2>
                    <h2 class="<?= $produto['ativo'] ? 'pd-atv' : 'pd-inativo' ?>"><?= $produto['ativo'] ? 'Ativo' : 'Inativo' ?></h2>
                </div>
                <div class="alteracao">
                    <a href="editar-produto.php?id=<?= (int) $produto['id_produto'] ?>" aria-label="Editar <?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?>"><img src="imagens/lapis.png" alt="Editar"></a>
                    <form method="post" onsubmit="return confirm('Deseja excluir este produto?')">
                        <input type="hidden" name="acao" value="excluir">
                        <input type="hidden" name="id_produto" value="<?= (int) $produto['id_produto'] ?>">
                        <button type="submit" aria-label="Excluir <?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?>"><img src="imagens/bt-excluir.png" alt="Excluir"></button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>

</html>
