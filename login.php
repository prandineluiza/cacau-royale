<?php
$tipoEsperado = 'usuario';
require_once __DIR__ . '/data/processar-login.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/padrao.css">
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
        <h2>SOU CLIENTE</h2>
        <a href="login-adm.php"><h2>SOU ADMINISTRADOR</h2></a>
    </div>
    <hr class="linha-horizontal">
</div>

<form class="formulario" method="post" action="">
    <?php if ($erroLogin !== ''): ?>
        <p role="alert" style="color: #b00020; text-align: center;"><?php echo htmlspecialchars($erroLogin, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

        <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" autocomplete="username" required
                placeholder="Digite seu e-mail" value="<?php echo htmlspecialchars($emailLogin, ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="campo">
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" autocomplete="current-password" required
                placeholder="Digite sua senha">
        </div>

<div class="lembrar">
    <div class="check">
    <input type="checkbox" id="lembrar">
    <label for="lembrar">Lembrar de mim</label>
    </div>
    <h3>ESQUECI MINHA SENHA</h3>
</div>

<div class="final">
    <button type="submit">ENTRAR NA MINHA CONTA</button>
</div>
</form>

<div class="demonstracao">
    <h3>ACESSO DE DEMONSTRAÇÃO</h3>
    <p>
        Entre com o e-mail e a senha cadastrados para sua conta de cliente.
    </p>
</div>

<div class="complemento">
        <h2>Ainda não tem uma conta? <a href="telacadastrar.php"><span>Criar Cadastro</span></a></h2>
    </div>
</body>
</html>
