<?php
require_once __DIR__ . '/data/admin-auth.php';
require_once __DIR__ . '/data/conexao.php';

$idProduto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
if (!$idProduto) {
    header('Location: produtos.php');
    exit;
}

$stmt = $conn->prepare('SELECT p.codigo, p.nome_produto, p.preco, p.imagem, p.data_validade, p.ativo, COALESCE(e.quantidade, 0) AS quantidade, COALESCE(e.quantidade_minima, 5) AS quantidade_minima FROM produtos p LEFT JOIN estoque e ON e.id_produto = p.id_produto WHERE p.id_produto = ?');
$stmt->bind_param('i', $idProduto);
$stmt->execute();
$produto = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$produto) {
    header('Location: produtos.php?erro=nao-encontrado');
    exit;
}

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['codigo', 'nome_produto', 'preco', 'data_validade', 'quantidade', 'quantidade_minima', 'imagem'] as $campo) {
        $produto[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }
    $produto['ativo'] = isset($_POST['ativo']) ? 1 : 0;
    $preco = str_replace(',', '.', $produto['preco']);
    $quantidade = filter_var($produto['quantidade'], FILTER_VALIDATE_INT);
    $quantidadeMinima = filter_var($produto['quantidade_minima'], FILTER_VALIDATE_INT);
    $validade = DateTime::createFromFormat('!Y-m-d', $produto['data_validade']);

    if ($produto['codigo'] === '' || $produto['nome_produto'] === '' || $produto['preco'] === '' || $produto['data_validade'] === '') {
        $erro = 'Preencha código, nome, preço e validade.';
    } elseif (strlen($produto['codigo']) > 20 || strlen($produto['nome_produto']) > 150) {
        $erro = 'O código ou nome ultrapassa o limite permitido.';
    } elseif (!is_numeric($preco) || (float) $preco <= 0 || $quantidade === false || $quantidade < 0 || $quantidadeMinima === false || $quantidadeMinima < 0) {
        $erro = 'Informe preço e quantidades válidos.';
    } elseif (!$validade || $validade->format('Y-m-d') !== $produto['data_validade']) {
        $erro = 'Informe uma data de validade válida.';
    } else {
        try {
            $conn->begin_transaction();
            $stmt = $conn->prepare('UPDATE produtos SET codigo = ?, nome_produto = ?, preco = ?, imagem = ?, data_validade = ?, ativo = ? WHERE id_produto = ?');
            $stmt->bind_param('ssdssii', $produto['codigo'], $produto['nome_produto'], $preco, $produto['imagem'], $produto['data_validade'], $produto['ativo'], $idProduto);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare('INSERT INTO estoque (id_produto, quantidade, quantidade_minima) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantidade = VALUES(quantidade), quantidade_minima = VALUES(quantidade_minima)');
            $stmt->bind_param('iii', $idProduto, $quantidade, $quantidadeMinima);
            $stmt->execute();
            $stmt->close();
            $conn->commit();
            header('Location: produtos.php?salvo=1');
            exit;
        } catch (Throwable $falha) {
            $conn->rollback();
            error_log('Falha ao editar produto: ' . $falha->getMessage());
            $erro = $conn->errno === 1062 ? 'Já existe um produto com esse código.' : 'Não foi possível salvar as alterações.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/editar-produto.css">
    <title>Editar Produto</title>
</head>
<body>

    <?php if ($erro !== ''): ?>
        <p class="mensagem-form erro" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <div class="head">
    <div class="esc-novo">
        <p>EDITAR CADASTRO</p>
        <h1>Editar Produto</h1>
    </div>
    <a href="produtos.php"><img src="imagens/saida.png" href="produtos.html" alt=""></a>
</div>

<form class="editar-prod" method="post">
    <input type="hidden" name="id_produto" value="<?= (int) $idProduto ?>">
    <div class="inf-prod">

        <label>Nome do produto:</label>
        <input type="text" name="nome_produto" maxlength="150" required value="<?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?>">
    
        <label>Código do produto:</label>
        <input type="text" name="codigo" maxlength="20" required value="<?= htmlspecialchars($produto['codigo'], ENT_QUOTES, 'UTF-8') ?>">
    
    </div>

    <div class="valores-prod">

        <div class="preco-pr">
            <label>Preço da venda:</label>
            <input type="number" step="0.01" name="preco" min="0.01" required value="<?= htmlspecialchars((string) $produto['preco'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="vali-pr">
            <label>Data de validade:</label>
            <input type="date" name="data_validade" required value="<?= htmlspecialchars($produto['data_validade'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

    </div>

    <div class="valores-prod">

        <div class="est-at">
            <label>Estoque atual:</label>
            <input type="number" name="quantidade" min="0" required value="<?= (int) $produto['quantidade'] ?>">
        </div>

        <div class="est-min">
            <label>Estoque mínimo:</label>
            <input type="number" name="quantidade_minima" min="0" required value="<?= (int) $produto['quantidade_minima'] ?>">
        </div>
    </div>
    <div class="img-prod">
        <label>URL da imagem:</label>
        <input type="text" name="imagem" maxlength="255" placeholder="imagens/produto.png" value="<?= htmlspecialchars($produto['imagem'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="prod-ativo">
        <div class="pd-ativo">
            <h2>Produto ativo na loja</h2>
            <p>Disponível para visualização e compra</p>
        </div>
        <div class="switch">
            <input class="check" type="checkbox" name="ativo" id="ativo" value="1" <?= $produto['ativo'] ? 'checked' : '' ?>>
        </div>
    </div>

<div class="botoes">
    <a class="cancel" href="produtos.php">Cancelar</a>
    <button class="cadastrado" type="submit">Salvar alterações</button>
</div>
</form>
    
</body>
</html>
