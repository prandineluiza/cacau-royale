<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/conexao.php';

function executarMigracao(mysqli $conn, string $sql): void
{
    if (!$conn->query($sql)) {
        throw new RuntimeException($conn->error);
    }
}

try {
    $colunas = [];
    $resultado = $conn->query('SHOW COLUMNS FROM produtos');
    while ($linha = $resultado->fetch_assoc()) {
        $colunas[$linha['Field']] = true;
    }

    if (!isset($colunas['codigo'])) {
        executarMigracao($conn, 'ALTER TABLE produtos ADD COLUMN codigo VARCHAR(20) NULL AFTER id_produto');
    }
    executarMigracao($conn, "UPDATE produtos SET codigo = CONCAT('CR-', LPAD(id_produto, 4, '0')) WHERE codigo IS NULL OR codigo = ''");
    executarMigracao($conn, 'ALTER TABLE produtos MODIFY codigo VARCHAR(20) NOT NULL');

    $codigoUnico = false;
    $resultado = $conn->query('SHOW INDEX FROM produtos');
    while ($linha = $resultado->fetch_assoc()) {
        if ($linha['Column_name'] === 'codigo' && (int) $linha['Non_unique'] === 0) {
            $codigoUnico = true;
        }
    }
    if (!$codigoUnico) {
        executarMigracao($conn, 'ALTER TABLE produtos ADD UNIQUE KEY uq_produtos_codigo (codigo)');
    }

    if (!isset($colunas['ativo'])) {
        executarMigracao($conn, 'ALTER TABLE produtos ADD COLUMN ativo TINYINT(1) NOT NULL DEFAULT 1');
    }

    executarMigracao($conn, 'INSERT INTO estoque (id_produto, quantidade, quantidade_minima) SELECT p.id_produto, 0, 5 FROM produtos p LEFT JOIN estoque e ON e.id_produto = p.id_produto WHERE e.id_produto IS NULL');

    executarMigracao($conn, "CREATE TABLE IF NOT EXISTS pedidos (
        id_pedido INT PRIMARY KEY AUTO_INCREMENT,
        nome_cliente VARCHAR(150) NOT NULL,
        email_cliente VARCHAR(150) NOT NULL,
        forma_pagamento VARCHAR(50) NOT NULL,
        canal ENUM('online', 'fisica') NOT NULL DEFAULT 'online',
        status ENUM('pendente', 'pago', 'cancelado') NOT NULL DEFAULT 'pendente',
        total DECIMAL(10,2) NOT NULL,
        itens_json LONGTEXT NOT NULL,
        criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_pedidos_status_data (status, criado_em)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    executarMigracao($conn, "CREATE TABLE IF NOT EXISTS vendas (
        id_venda INT PRIMARY KEY AUTO_INCREMENT,
        id_pedido INT NOT NULL UNIQUE,
        total DECIMAL(10,2) NOT NULL,
        forma_pagamento VARCHAR(50) NOT NULL,
        canal ENUM('online', 'fisica') NOT NULL DEFAULT 'online',
        status ENUM('confirmada', 'estornada') NOT NULL DEFAULT 'confirmada',
        vendido_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_vendas_pedido FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

    foreach (['pedidos', 'vendas'] as $tabela) {
        $colunasTabela = [];
        $resultado = $conn->query("SHOW COLUMNS FROM {$tabela}");
        while ($linha = $resultado->fetch_assoc()) {
            $colunasTabela[$linha['Field']] = true;
        }
        if (!isset($colunasTabela['canal'])) {
            executarMigracao($conn, "ALTER TABLE {$tabela} ADD COLUMN canal ENUM('online', 'fisica') NOT NULL DEFAULT 'online'");
        }
    }

    echo "Migração administrativa concluída.\n";
} catch (Throwable $erro) {
    error_log('Falha na migração administrativa: ' . $erro->getMessage());
    fwrite(STDERR, "Falha na migração administrativa: {$erro->getMessage()}\n");
    exit(1);
}
