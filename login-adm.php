



<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login ADM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/adm.css">
</head>
<body>
    <div class="inicio">
        <div class="topo">
            <h3>SUA CONTA ROYALE</h3>
            <a href="inicio.php">Retornar a loja</a>
        </div>
        <h2>Entre na sua conta</h2>
        <p>Continue sua experiência com a Cacau Royale</p>
    </div>

    <div class="meio">
    <div class="opcoes">
        <a href="telaloginclientes.php"><h2>SOU CLIENTE</h2></a>
        <h2>SOU ADMINISTRADOR</h2>
    </div>
    <hr class="linha-horizontal">
</div>

<div class="formulario">

        <div class="campo">
            <label>E-mail</label>
            <input type="text" placeholder="Digite seu e-mail">
        </div>

        <div class="campo">
            <label>Senha</label>
            <input type="email" placeholder="Digite sua senha">
        </div>
<div>
<div class="lembrar">
    <div class="check">
    <input type="checkbox" id="lembrar">
    <label for="lembrar">Lembrar de mim</label>
    </div>
    <h3>ESQUECI MINHA SENHA</h3>
</div>

<div class="final">
    <button>ENTRAR NA MINHA CONTA</button>
</div>

<div class="demonstracao">
    <h3>ACESSO DE DEMONSTRAÇÃO</h3>
    <p>
        Os dados já estão preenchidos. Use a senha 123456 e alterne entre Cliente e Administrador acima.
    </p>
</div>

<div class="complemento">
        <h2>Ainda não tem uma conta? <a href="telacadastrar.php"><span>Criar Cadastro</span></a></h2>
    </div> 
</body>
</html>