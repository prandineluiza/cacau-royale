<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/cadastro-produto.css">
    <link rel="stylesheet" href="css/cadastro-produto.css">
    <link rel="stylesheet" href="css/cadastro-produto.css">
    <title>Cadastro Produto</title>
</head>

<body>

<div class="head">
    <div class="esc-novo">
        <p>NOVO CADASTRO</p>
        <h1>Cadastrar Produto</h1>
    </div>
    <img src="imgs/saida.png" href="produtos.html" alt="">
</div>

<div class="cadastro-prod">
    <div class="inf-prod">

        <h2>Nome do produto:</h2>
        <input type="text" name="" id="" placeholder="Digite aqui o nome do produto...">
    
        <h2>Código do produto:</h2>
        <input type="text" name="" id="" placeholder="Digite aqui o CR do produto...">
    </div>

    <div class="valores-prod">

        <div class="preco-pr">
            <h2>Preço da venda:</h2>
            <input type="number" step="0.01" name="" id="" min="0" placeholder="R$0.00">
        </div>

        <div class="vali-pr">
            <h2>Data de validade:</h2>
            <input type="date"  name="" id="" placeholder="">
        </div>

    </div>

    <div class="valores-prod">

        <div class="est-at">
            <h2>Estoque atual:</h2>
            <input type="number" name="" id="" min="0" placeholder="0">
        </div>

        <div class="est-min">
            <h2>Estoque mínimo:</h2>
            <input type="number"  name="" id="" min="1" placeholder="1">
        </div>
    </div>
    <div class="img-prod">
        <h2>URL da imagem:</h2>
        <input type="url" name="" id="" placeholder="https://images..." >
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
    <a class="cancel" href="produtos.html">Cancelar</a>
    <button class="cadastrado">Cadastrar produto</button>
</div>

</body>

</html>