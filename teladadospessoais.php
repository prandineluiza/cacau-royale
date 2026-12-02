<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario_id']) || !in_array($_SESSION['tipo_usuario'] ?? '', ['usuario', 'administrador'], true)) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/data/conexao.php';

$dadosUsuario = null;
$erroDados = '';
$stmt = $conn->prepare(
    'SELECT nome, email, data_nascimento, telefone, data_cadastro
     FROM usuarios
     WHERE id_usuario = ? AND tipo_usuario = ?
     LIMIT 1'
);

if (!$stmt) {
    error_log('Falha ao preparar consulta dos dados pessoais: ' . $conn->error);
    $erroDados = 'Não foi possível carregar seus dados no momento.';
} else {
    $usuarioId = (int) $_SESSION['usuario_id'];
    $tipoUsuario = $_SESSION['tipo_usuario'];
    $stmt->bind_param('is', $usuarioId, $tipoUsuario);

    if (!$stmt->execute()) {
        error_log('Falha ao carregar dados pessoais: ' . $stmt->error);
        $erroDados = 'Não foi possível carregar seus dados no momento.';
    } else {
        $stmt->bind_result($nome, $email, $dataNascimento, $telefone, $dataCadastro);
        if ($stmt->fetch()) {
            $dadosUsuario = [
                'nome' => $nome,
                'email' => $email,
                'data_nascimento' => $dataNascimento,
                'telefone' => $telefone,
                'data_cadastro' => $dataCadastro,
            ];
        } else {
            $_SESSION = [];
            session_destroy();
            header('Location: login.php');
            exit;
        }
    }

    $stmt->close();
}

$escapar = static fn($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
?>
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
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/padrao.css">
</head>
<body>
    <?php include "./view/header.php"?>

    <div class="inicio">
        <h1>Dados pessoais</h1>
        <?php if ($dadosUsuario !== null): ?>
            <div class="conta">
                <h3><?= $escapar($dadosUsuario['nome']) ?></h3>
                <p><?= $escapar($dadosUsuario['email']) ?></p>
            </div>
        <?php endif; ?>
    </div>

    <hr>

    <?php if ($erroDados !== ''): ?>
        <p class="erro-dados" role="alert"><?= $escapar($erroDados) ?></p>
    <?php endif; ?>

    <?php if ($dadosUsuario !== null): ?>
    <div class="infomacoes">

        <div class="formulario" aria-label="Dados da conta">

            <div class="campo">
                <label for="nome">Nome Completo</label>
                <input id="nome" type="text" value="<?= $escapar($dadosUsuario['nome']) ?>" readonly>
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input id="email" type="email" value="<?= $escapar($dadosUsuario['email']) ?>" readonly>
            </div>

            <div class="campo">
                <label for="data-nascimento">Data de Nascimento</label>
                <input id="data-nascimento" type="date" value="<?= $escapar($dadosUsuario['data_nascimento']) ?>" readonly>
            </div>

            <div class="campo">
                <label for="telefone">Telefone</label>
                <input id="telefone" type="tel" value="<?= $escapar($dadosUsuario['telefone']) ?>" readonly>
            </div>

        </div>

        <div class="demonstracao">
            <h2>Informações da conta</h2>
            <p>Perfil: <?= $_SESSION['tipo_usuario'] === 'administrador' ? 'Administrador' : 'Cliente' ?></p>
            <p>Conta criada em: <?= $escapar(date('d/m/Y', strtotime($dadosUsuario['data_cadastro']))) ?></p>
            <p>A senha não é exibida por segurança.</p>
        </div>

    </div>
    <?php endif; ?>

    <?php if (($_SESSION['tipo_usuario'] ?? '') !== 'administrador') include "./view/footer.php" ?>

</body>
</html>
