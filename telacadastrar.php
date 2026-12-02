<?php
session_start();

require_once __DIR__ . "/data/conexao.php";
$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $data = trim($_POST['data'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

     if ($nome === '' || $email === '' || $data === '' || $telefone === '' || $senha === '' || $confirmar === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (preg_match_all('/./us', $nome) > 100) {
        $erro = 'O nome deve ter no máximo 100 caracteres.';
    } elseif (strlen($email) > 150) {
        $erro = 'O e-mail deve ter no máximo 150 caracteres.';
    } elseif (strlen($senha) < 8) {
        $erro = 'A senha deve ter pelo menos 8 caracteres.';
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
            $dataFormatada = $data_nascimento->format('Y-m-d');
            $sqlCheck = "SELECT id_usuario FROM usuarios WHERE email = ? LIMIT 1";
            $stmtCheck = $conn->prepare($sqlCheck);
            if (!$stmtCheck) {
                error_log('Falha ao preparar consulta de cadastro: ' . $conn->error);
                $erro = 'Não foi possível realizar o cadastro agora. Tente novamente.';
            } else {
                $stmtCheck->bind_param("s", $email);
                $stmtCheck->execute();
                $stmtCheck->store_result();
            }

            if ($stmtCheck && $stmtCheck->num_rows > 0) {
                $erro = 'Este e-mail já está cadastrado.';
            } elseif ($stmtCheck) {
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                $sql = "INSERT INTO usuarios (nome, email, senha, data_nascimento, telefone) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);

                if ($stmt) {
                    $stmt->bind_param("sssss", $nome, $email, $senhaHash, $dataFormatada, $telefone);
                    if ($stmt->execute()) {
                        $sucesso = 'Cadastro realizado com sucesso! Faça login.';
                        $nome = $email = $data = $telefone = '';
                    } else {
                        $erro = 'Erro ao cadastrar usuário. Tente novamente.';
                    }
                    $stmt->close();
                } else {
                    $erro = 'Erro na preparação da consulta.';
                }
            }
            if ($stmtCheck) {
                $stmtCheck->close();
            }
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
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/padrao.css">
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
                <input id="nome" name="nome" required maxlength="100" autocomplete="name" type="text" placeholder="Digite seu nome" value="<?php echo htmlspecialchars($nome ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input id="email" name="email" required maxlength="150" autocomplete="email" type="email" placeholder="Digite seu e-mail" value="<?php echo htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="campo">
                <label for="data">Data de Nascimento</label>
                <input id="data" name="data" required autocomplete="bday" type="date" value="<?php echo htmlspecialchars($data ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="campo">
                <label for="telefone">Telefone</label>
                <input id="telefone" name="telefone" required maxlength="20" autocomplete="tel" type="tel" placeholder="(XX)XXXXX-XXXX" value="<?php echo htmlspecialchars($telefone ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="campo senha">
                <label for="senha">Senha</label>
                <div class="inputSenha">
                    <input name="senha" required minlength="8" autocomplete="new-password" type="password" id="senha" placeholder="Digite sua senha">
                    <button type="button" onclick="mostrarSenha('senha', this)">◉</button>
                </div>
            </div>

            <div class="campo senha">
                <label for="confirmar">Confirmar senha</label>
                <div class="inputSenha">
                    <input name="confirmar" required minlength="8" autocomplete="new-password" type="password" id="confirmarSenha" placeholder="Confirme sua senha">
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
