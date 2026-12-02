<?php
/**
 * Executar no terminal: php data/provisionar-contas.php
 * Credenciais chegam por variáveis de ambiente para não ficarem salvas no código.
 * O script é exclusivo para CLI e pode ser executado mais de uma vez.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$senhaAdmin = getenv('CACAU_ADMIN_PASSWORD');
$senhaCliente = getenv('CACAU_CLIENT_PASSWORD');
if (!is_string($senhaAdmin) || $senhaAdmin === '' || !is_string($senhaCliente) || $senhaCliente === '') {
    fwrite(STDERR, "Defina CACAU_ADMIN_PASSWORD e CACAU_CLIENT_PASSWORD antes de executar.\n");
    exit(1);
}

require_once __DIR__ . '/conexao.php';
$conn->begin_transaction();

try {
    $colunas = [];
    $resultadoColunas = $conn->query('SHOW COLUMNS FROM usuarios');
    while ($coluna = $resultadoColunas->fetch_assoc()) {
        $colunas[$coluna['Field']] = true;
    }

    if (!isset($colunas['data_nascimento'])) {
        $conn->query("ALTER TABLE usuarios ADD COLUMN data_nascimento DATE NOT NULL DEFAULT '1900-01-01'");
    }
    if (!isset($colunas['telefone'])) {
        $conn->query("ALTER TABLE usuarios ADD COLUMN telefone VARCHAR(20) NOT NULL DEFAULT ''");
    }

    $stmt = $conn->prepare('SELECT id_usuario FROM usuarios WHERE email = ? LIMIT 1');
    $emailAdmin = 'alice@gmail.com';
    $stmt->bind_param('s', $emailAdmin);
    $stmt->execute();
    $stmt->bind_result($idAdmin);
    $adminExiste = $stmt->fetch();
    $stmt->close();

    $hashAdmin = password_hash($senhaAdmin, PASSWORD_DEFAULT);
    if ($adminExiste) {
        $stmt = $conn->prepare("UPDATE usuarios SET senha = ?, tipo_usuario = 'administrador' WHERE id_usuario = ?");
        $stmt->bind_param('si', $hashAdmin, $idAdmin);
        $stmt->execute();
        $stmt->close();
        echo "Conta administrativa alice@gmail.com atualizada.\n";
    } else {
        $nomeAdmin = 'Alice';
        $telefoneVazio = '';
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, tipo_usuario, data_nascimento, telefone) VALUES (?, ?, ?, 'administrador', '1900-01-01', ?)");
        $stmt->bind_param('ssss', $nomeAdmin, $emailAdmin, $hashAdmin, $telefoneVazio);
        $stmt->execute();
        $stmt->close();
        echo "Conta administrativa alice@gmail.com criada.\n";
    }

    $emailCliente = 'marina@gmail.com';
    $stmt = $conn->prepare('SELECT id_usuario FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $emailCliente);
    $stmt->execute();
    $stmt->bind_result($idCliente);
    $clienteExiste = $stmt->fetch();
    $stmt->close();

    if ($clienteExiste) {
        echo "A conta marina@gmail.com já existe; senha e dados foram mantidos.\n";
    } else {
        $nomeCliente = 'Marina';
        $hashCliente = password_hash($senhaCliente, PASSWORD_DEFAULT);
        $telefoneVazio = '';
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, tipo_usuario, data_nascimento, telefone) VALUES (?, ?, ?, 'usuario', '1900-01-01', ?)");
        $stmt->bind_param('ssss', $nomeCliente, $emailCliente, $hashCliente, $telefoneVazio);
        $stmt->execute();
        $stmt->close();
        echo "Conta de cliente marina@gmail.com criada.\n";
    }

    $conn->commit();
} catch (Throwable $erro) {
    $conn->rollback();
    error_log('Falha ao provisionar contas: ' . $erro->getMessage());
    fwrite(STDERR, "Falha ao configurar contas. Consulte o log de erros.\n");
    exit(1);
}
