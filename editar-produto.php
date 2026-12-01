<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/editar-produto.css">
    <title>Editar Produto</title>
</head>
<body>

    <div class="head">
    <div class="esc-novo">
        <p>EDITAR CADASTRO</p>
        <h1>Editar Produto</h1>
    </div>
    <a href="produtos.php"><img src="imagens/saida.png" href="produtos.html" alt=""></a>
</div>

<div class="editar-prod">
    <div class="inf-prod">

        <label>Nome do produto:</label>
        <input type="text" name="" id="" >
    
        <label>Código do produto:</label>
        <input type="text" name="" id="" placeholder="">
    
    </div>

    <div class="valores-prod">

        <div class="preco-pr">
            <label>Preço da venda:</label>
            <input type="number" step="0.01" name="" id="" min="0" placeholder="">
        </div>

        <div class="vali-pr">
            <label>Data de validade:</label>
            <input type="date"  name="" id="" placeholder="">
        </div>

    </div>

    <div class="valores-prod">

        <div class="est-at">
            <label>Estoque atual:</label>
            <input type="number" name="" id="" min="0" placeholder="0">
        </div>

        <div class="est-min">
            <label>Estoque mínimo:</label>
            <input type="number"  name="" id="" min="1" placeholder="1">
        </div>
    </div>
    <div class="img-prod">
        <label>URL da imagem:</label>
        <input type="url" name="" id="" placeholder="choco-1.png" >
    </div>

    <div class="prod-ativo">
        <div class="pd-ativo">
            <h2>Produto ativo na loja</h2>
            <p>Disponível para visualização e compra</p>
        </div>
        <div class="switch">
            <input class="check" type="checkbox" name="" id="">
        </div>
    </div>
</div>

<div class="botoes">
    <a class="cancel" href="produtos.php">Cancelar</a>
    <button class="cadastrado" type="submit">Editar produto</button>
</div>
    
</body>
</html>