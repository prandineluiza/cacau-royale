<?php
session_start();

require_once "data/conexao.php";
$erro = '';
$sucesso = '';

$conn = new mysqli($host, $user, $password, $dbname);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $data = trim($_POST['data'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

     if ($nome === '' || $email === '' || $data === '' || $telefone === '' || $senha === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif ($senha !== $confirmar) {
        $erro = 'A senha e a confirmação de senha não coincidem.';
    } else {
        $data_nascimento = DateTime::createFromFormat('Y-m-d', $data);
        $hoje = new DateTime();

        if (!$data_nascimento || $data_nascimento > $hoje) {
            $erro = 'Informe uma data de nascimento válida.';
        } else {
            // Usando $conn (conforme definido no seu conexao.php)
            $sqlCheck = "SELECT id_usuario FROM usuarios WHERE email = ?";
            $stmtCheck = $conn->prepare($sqlCheck);
            $stmtCheck->bind_param("s", $email);
            $stmtCheck->execute();
            $stmtCheck->store_result();

            if ($stmtCheck->num_rows > 0) {
                $erro = 'Este e-mail já está cadastrado.';
            } else {
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);

                if ($stmt) {
                    $stmt->bind_param("sss", $nome, $email, $senhaHash);
                    if ($stmt->execute()) {
                        $sucesso = 'Cadastro realizado com sucesso! Faça login.';
                    } else {
                        $erro = 'Erro ao cadastrar usuário. Tente novamente.';
                    }
                    $stmt->close();
                } else {
                    $erro = 'Erro na preparação da consulta.';
                }
            }
            $stmtCheck->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="css/cadastrar.css">
    <link rel="stylesheet" href="css/header-adm.css">
</head>

<body>
    <div class="inicio">
        <div class="topo">
            <h3>CONTA ROYALE</h3>
            <a href="login.php"><button type="button">Voltar ao login</button></a>
        </div>
        <h2>Cadastrar</h2>
        <p>Faça parte do nosso universo de chocolates</p>
        <hr class="linha-horizontal">
    </div>

    <!-- Exibição de Erros ou Sucesso -->
    <?php if (!empty($erro)): ?>
        <div style="color: red; text-align: center; margin-bottom: 15px; font-weight: bold;"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <?php if (!empty($sucesso)): ?>
        <div style="color: green; text-align: center; margin-bottom: 15px; font-weight: bold;"><?php echo htmlspecialchars($sucesso); ?></div>
    <?php endif; ?>

    <div class="infomacoes">
        <form class="formulario" method="POST" action="">

            <div class="campo">
                <label for="nome">Nome Completo</label>
                <input name="nome" required type="text" placeholder="Digite seu nome" value="<?php echo htmlspecialchars($nome ?? ''); ?>">
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input name="email" required type="email" placeholder="Digite seu e-mail" value="<?php echo htmlspecialchars($email ?? ''); ?>">
            </div>

            <div class="campo">
                <label for="data">Data de Nascimento</label>
                <input name="data" required type="date" value="<?php echo htmlspecialchars($data ?? ''); ?>">
            </div>

            <div class="campo">
                <label for="telefone">Telefone</label>
                <input name="telefone" required type="tel" placeholder="(XX)XXXXX-XXXX" value="<?php echo htmlspecialchars($telefone ?? ''); ?>">
            </div>

            <div class="campo senha">
                <label for="senha">Senha</label>
                <div class="inputSenha">
                    <input name="senha" required type="password" id="senha" placeholder="Digite sua senha">
                    <button type="button" onclick="mostrarSenha('senha', this)">◉</button>
                </div>
            </div>

            <div class="campo senha">
                <label for="confirmar">Confirmar senha</label>
                <div class="inputSenha">
                    <input name="confirmar" required type="password" id="confirmarSenha" placeholder="Confirme sua senha">
                    <button type="button" onclick="mostrarSenha('confirmarSenha', this)">◉</button>
                </div>
            </div>

            <div class="final" style="margin-top: 20px;">
                <button type="submit">CADASTRO</button>
            </div>

        </form>
    </div>
    <div class="complemento">
        <h2>Já tem uma conta? <a href="login.php"><span>Faça Login</span></a></h2>
    </div>

    <script>
        function mostrarSenha(idInput, botao) {
            const input = document.getElementById(idInput);
            if (input.type === "password") {
                input.type = "text";
                botao.style.opacity = "0.6";
            } else {
                input.type = "password";
                botao.style.opacity = "1";
            }
        }
    </script>
</body>

</html>