
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dados Pessoais</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/dadospessoais.css">
    <link rel="stylesheet" href="css/header-cliente.css">
    <link rel="stylesheet" href="css/footer.css">
</head>
<body>

    <?php include "./view/header-cliente.php"?>

    <div class="inicio">
        <h1>Dados pessoais</h1>
        <div class="conta">
            <h3>Marina Costa</h3>
            <p>cliente@aurora.com</p>
        </div>
    </div>

    <hr>

    <div class="infomacoes">

        <div class="formulario">

            <div class="campo">
                <label>Nome Completo</label>
                <input type="text" placeholder="Digite seu nome">
            </div>

            <div class="campo">
                <label>E-mail</label>
                <input type="email" placeholder="Digite seu e-mail">
            </div>

            <div class="campo">
                <label>Data de Nascimento</label>
                <input type="date">
            </div>

            <div class="campo">
                <label>Telefone</label>
                <input type="tel" placeholder="(XX)XXXXX-XXXX">
            </div>

            <div class="campo senha">
                <label>Senha</label>
                <div class="inputSenha">
                    <input type="password" id="senha" placeholder="Digite sua senha">
                    <button type="button" onclick="mostrarSenha('senha', this)">◉</button>
                </div>
            </div>

        </div>

        <div class="demonstracao">
            <h2>Dados pessoais</h2>
            <p>Rua das flores, 1928, ap. 42</p>
            <p>Jardins - São Paulo, SP</p>
            <p>01428-000</p>
            <h3>EDITAR ENDEREÇO</h3>
        </div>

    </div>

    <?php include "./view/footer.php"?>

</body>
</html>
