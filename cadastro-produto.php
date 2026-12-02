<?php
require_once __DIR__ . '/data/admin-auth.php';
require_once __DIR__ . '/data/conexao.php';

$erro = '';
$dados = [
    'codigo' => '', 'nome_produto' => '', 'preco' => '',
    'data_validade' => '', 'quantidade' => '0', 'quantidade_minima' => '5',
    'imagem' => '', 'ativo' => true,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['codigo', 'nome_produto', 'preco', 'data_validade', 'quantidade', 'quantidade_minima', 'imagem'] as $campo) {
        $dados[$campo] = trim((string) ($_POST[$campo] ?? ''));
    }
    $dados['ativo'] = isset($_POST['ativo']);
    $preco = str_replace(',', '.', $dados['preco']);
    $quantidade = filter_var($dados['quantidade'], FILTER_VALIDATE_INT);
    $quantidadeMinima = filter_var($dados['quantidade_minima'], FILTER_VALIDATE_INT);
    $validade = DateTime::createFromFormat('!Y-m-d', $dados['data_validade']);

    if ($dados['codigo'] === '' || $dados['nome_produto'] === '' || $dados['preco'] === '' || $dados['data_validade'] === '') {
        $erro = 'Preencha código, nome, preço e validade.';
    } elseif (strlen($dados['codigo']) > 20 || strlen($dados['nome_produto']) > 150) {
        $erro = 'O código ou nome ultrapassa o limite permitido.';
    } elseif (!is_numeric($preco) || (float) $preco <= 0 || $quantidade === false || $quantidade < 0 || $quantidadeMinima === false || $quantidadeMinima < 0) {
        $erro = 'Informe preço e quantidades válidos.';
    } elseif (!$validade || $validade->format('Y-m-d') !== $dados['data_validade']) {
        $erro = 'Informe uma data de validade válida.';
    } else {
        try {
            $conn->begin_transaction();
            $ativo = $dados['ativo'] ? 1 : 0;
            $stmt = $conn->prepare('INSERT INTO produtos (codigo, nome_produto, preco, imagem, data_validade, ativo) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('ssdssi', $dados['codigo'], $dados['nome_produto'], $preco, $dados['imagem'], $dados['data_validade'], $ativo);
            $stmt->execute();
            $idProduto = $conn->insert_id;
            $stmt->close();

            $stmt = $conn->prepare('INSERT INTO estoque (id_produto, quantidade, quantidade_minima) VALUES (?, ?, ?)');
            $stmt->bind_param('iii', $idProduto, $quantidade, $quantidadeMinima);
            $stmt->execute();
            $stmt->close();
            $conn->commit();
            header('Location: produtos.php?salvo=1');
            exit;
        } catch (Throwable $falha) {
            $conn->rollback();
            error_log('Falha ao cadastrar produto: ' . $falha->getMessage());
            $erro = $conn->errno === 1062 ? 'Já existe um produto com esse código.' : 'Não foi possível cadastrar o produto.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/cadastro-produto.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/padrao.css">
    <title>Cadastro Produto</title>
</head>

<body>


<?php if ($erro !== ''): ?>
    <p class="mensagem-form erro" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<div class="head">
    <div class="esc-novo">
        <p>NOVO CADASTRO</p>
        <h1>Cadastrar Produto</h1>
    </div>
    <a href="produtos.php"><img src="imagens/saida.png" href="produtos.php" alt=""></a>
</div>

<form class="cadastro-prod" method="post">
    <div class="inf-prod">

        <h2>Nome do produto:</h2>
        <input type="text" name="nome_produto" maxlength="150" required placeholder="Digite aqui o nome do produto..." value="<?= htmlspecialchars($dados['nome_produto'], ENT_QUOTES, 'UTF-8') ?>">
    
        <h2>Código do produto:</h2>
        <input type="text" name="codigo" maxlength="20" required placeholder="Digite aqui o CR do produto..." value="<?= htmlspecialchars($dados['codigo'], ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="valores-prod">

        <div class="preco-pr">
            <h2>Preço da venda:</h2>
            <input type="number" step="0.01" name="preco" min="0.01" required placeholder="R$ 0,00" value="<?= htmlspecialchars($dados['preco'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="vali-pr">
            <h2>Data de validade:</h2>
            <input type="date" name="data_validade" required value="<?= htmlspecialchars($dados['data_validade'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

    </div>

    <div class="valores-prod">

        <div class="est-at">
            <h2>Estoque atual:</h2>
            <input type="number" name="quantidade" min="0" required value="<?= htmlspecialchars($dados['quantidade'], ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="est-min">
            <h2>Estoque mínimo:</h2>
            <input type="number" name="quantidade_minima" min="0" required value="<?= htmlspecialchars($dados['quantidade_minima'], ENT_QUOTES, 'UTF-8') ?>">
        </div>
    </div>
    <div class="img-prod">
        <h2>URL da imagem:</h2>
        <input type="text" name="imagem" maxlength="255" placeholder="imagens/produto.png" value="<?= htmlspecialchars($dados['imagem'], ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="prod-ativo">
        <div class="pd-ativo">
            <h2>Produto ativo na loja</h2>
            <p>Disponível para visualização e compra</p>
        </div>
        <div class="switch">
            <input class="check" type="checkbox" name="ativo" id="ativo" value="1" <?= $dados['ativo'] ? 'checked' : '' ?>>
        </div>
    </div>

<div class="botoes">
    <a class="cancel" href="produtos.php">Cancelar</a>
    <button class="cadastrado" type="submit">Cadastrar produto</button>
</div>
</form>

</body>

</html>
