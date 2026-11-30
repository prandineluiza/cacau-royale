<?php
session_start();
require_once "data/conexao.php";

// Verifica se já existem usuários cadastrados no banco
$resTotal = $conn->query("SELECT COUNT(*) AS total FROM usuarios");
$totalUsuarios = (int) $resTotal->fetch_assoc()['total'];

// Se já houver usuários, apenas um administrador logado pode cadastrar novos usuários
if ($totalUsuarios > 0) {
    if (!isset($_SESSION['id_usuario']) || $_SESSION['tipo_usuario'] !== 'administrador') {
        header("Location: telaloginadm.php");
        exit;
    }
}

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $data_nascimento = trim($_POST['data_nascimento'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    // Define o tipo de usuário: se for o 1º cadastro do sistema, vira administrador automaticamente
    $tipo_usuario = ($totalUsuarios === 0) ? 'administrador' : 'usuario';

    // Converte a data caso venha no formato brasileiro (dd/mm/aaaa) para o padrão do MySQL (aaaa-mm-dd)
    if (strpos($data_nascimento, '/') !== false) {
        $partesData = explode('/', $data_nascimento);
        if (count($partesData) === 3) {
            $data_nascimento = "{$partesData[2]}-{$partesData[1]}-{$partesData[0]}";
        }
    }

    // Validações dos campos
    if (strlen($nome) < 3) {
        $erro = "O nome completo deve ter pelo menos 3 caracteres.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Digite um e-mail válido.";
    } elseif (empty($data_nascimento) || !strtotime($data_nascimento)) {
        $erro = "Informe uma data de nascimento válida.";
    } elseif (strlen(preg_replace('/\D/', '', $telefone)) < 10) {
        $erro = "Digite um telefone válido com DDD.";
    } elseif (strlen($senha) < 6) {
        $erro = "A senha deve ter pelo menos 6 caracteres.";
    } elseif ($senha !== $confirmar) {
        $erro = "As senhas não coincidem!";
    } else {
        // Verifica se o e-mail já existe na tabela usuarios
        $stmtCheck = $conn->prepare("SELECT id_usuario FROM usuarios WHERE email = ?");
        $stmtCheck->bind_param("s", $email);
        $stmtCheck->execute();
        $stmtCheck->store_result();

        if ($stmtCheck->num_rows > 0) {
            $erro = "Este e-mail já está cadastrado.";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, data_nascimento, telefone, senha, tipo_usuario) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nome, $email, $data_nascimento, $telefone, $senhaHash, $tipo_usuario);

            if ($stmt->execute()) {
                // Se era o primeiro usuário do sistema, redireciona para o login
                if ($totalUsuarios === 0) {
                    header("Location: login.php?cadastrado=1");
                    exit;
                }
                $sucesso = "Usuário cadastrado com sucesso!";
            } else {
                $erro = "Erro ao cadastrar usuário: " . $stmt->error;
            }
            $stmt->close();
        }
        $stmtCheck->close();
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
            <button>Voltar ao login</button>
        </div>
        <h2>Cadastrar</h2>
        <p>Faça parte do nosso universo de chocolates</p>
        <hr class="linha-horizontal">
    </div>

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

            <div class="campo senha">
                <label>Confirmar senha</label>
                <div class="inputSenha">
                    <input type="password" id="confirmarSenha" placeholder="Confirme sua senha">
                    <button type="button" onclick="mostrarSenha('confirmarSenha', this)">◉</button>
                </div>
            </div>

        </div>
    </div>

    <div class="final">
        <button>CADASTRO</button>
    </div>

    <div class="complemento">
        <h2>Já tem uma conta? <span>Faça Login</span></h2>
    </div>
</body>

</html>