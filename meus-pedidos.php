<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario_id']) || ($_SESSION['tipo_usuario'] ?? '') !== 'usuario') {
    header('Location: ' . (($_SESSION['tipo_usuario'] ?? '') === 'administrador' ? 'geral.php' : 'login.php'));
    exit;
}

require_once __DIR__ . '/data/conexao.php';

$usuarioId = (int) $_SESSION['usuario_id'];
$erroPedidos = '';
$pedidos = [];
$stmt = $conn->prepare('SELECT email FROM usuarios WHERE id_usuario = ? AND tipo_usuario = \'usuario\' LIMIT 1');

if (!$stmt) {
    error_log('Falha ao preparar a consulta do cliente: ' . $conn->error);
    $erroPedidos = 'Não foi possível carregar seus pedidos no momento.';
} else {
    $stmt->bind_param('i', $usuarioId);
    if (!$stmt->execute()) {
        error_log('Falha ao carregar a conta do cliente: ' . $stmt->error);
        $erroPedidos = 'Não foi possível carregar seus pedidos no momento.';
    } else {
        $contaCliente = $stmt->get_result()->fetch_assoc();
        if (!$contaCliente) {
            $_SESSION = [];
            session_destroy();
            header('Location: login.php');
            exit;
        }
        $emailCliente = (string) $contaCliente['email'];
    }
    $stmt->close();
}

if ($erroPedidos === '') {
    $stmt = $conn->prepare(
        'SELECT p.id_pedido, p.nome_cliente, p.forma_pagamento, p.status, p.total, p.itens_json, p.criado_em
         FROM pedidos p
         WHERE p.email_cliente = ? AND p.canal = \'online\'
         ORDER BY p.criado_em DESC'
    );
    if (!$stmt) {
        error_log('Falha ao preparar histórico de pedidos do cliente: ' . $conn->error);
        $erroPedidos = 'Não foi possível carregar seus pedidos no momento.';
    } else {
        $stmt->bind_param('s', $emailCliente);
        if (!$stmt->execute()) {
            error_log('Falha ao carregar histórico de pedidos do cliente: ' . $stmt->error);
            $erroPedidos = 'Não foi possível carregar seus pedidos no momento.';
        } else {
            $pedidos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        $stmt->close();
    }
}

$statusPedido = [
    'pendente' => ['label' => 'Aguardando aprovação', 'classe' => 'pendente'],
    'pago' => ['label' => 'Aprovado', 'classe' => 'pago'],
    'cancelado' => ['label' => 'Cancelado', 'classe' => 'cancelado'],
];
$escapar = static fn($valor): string => htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus pedidos - Cacau Royale</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="imagens/favicon.png">
    <link rel="stylesheet" href="css/cliente.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/padrao.css">
</head>
<body>
    <?php include __DIR__ . '/view/header.php'; ?>

    <main class="pagina-meus-pedidos">
        <div class="cabecalho-meus-pedidos">
            <div>
                <p>CONTA</p>
                <h1>Meus pedidos</h1>
                <span>Acompanhe o status e os detalhes das suas compras.</span>
            </div>
            <a href="cliente.php">Minha conta</a>
        </div>

        <?php if ($erroPedidos !== ''): ?>
            <p class="erro-pedidos-cliente" role="alert"><?= $escapar($erroPedidos) ?></p>
        <?php elseif (!$pedidos): ?>
            <div class="pedidos-vazio">
                <h2>Nenhum pedido por aqui ainda</h2>
                <p>Seus pedidos feitos pelo site aparecerão nesta página.</p>
                <a href="compras.php">Explorar produtos</a>
            </div>
        <?php else: ?>
            <section class="lista-historico-pedidos" aria-label="Histórico de pedidos">
                <?php foreach ($pedidos as $pedido):
                    $itens = json_decode($pedido['itens_json'], true);
                    $itensValidos = is_array($itens);
                    $itens = $itensValidos ? $itens : [];
                    $primeiroItem = isset($itens[0]) && is_array($itens[0]) ? $itens[0] : [];
                    $tipoEntrega = match ($primeiroItem['tipo_entrega'] ?? '') {
                        'entrega' => 'Entrega',
                        'retirada' => 'Retirada na loja',
                        default => 'Não informado',
                    };
                    $cep = (string) ($primeiroItem['cep'] ?? '');
                    if (preg_match('/^\d{8}$/', $cep)) {
                        $cep = substr($cep, 0, 5) . '-' . substr($cep, 5);
                    }
                    $momentoPagamento = match ($primeiroItem['momento_pagamento'] ?? '') {
                        'na_entrega' => 'na entrega',
                        'na_retirada' => 'na retirada',
                        default => 'a combinar',
                    };
                    $estado = $statusPedido[$pedido['status']] ?? $statusPedido['pendente'];
                ?>
                    <article class="pedido-historico">
                        <div class="pedido-historico-cabecalho">
                            <div>
                                <p>Pedido #CR-<?= str_pad((string) $pedido['id_pedido'], 6, '0', STR_PAD_LEFT) ?></p>
                                <span><?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?> · <?= $escapar($pedido['nome_cliente']) ?></span>
                            </div>
                            <span class="status-pedido <?= $estado['classe'] ?>"><?= $escapar($estado['label']) ?></span>
                        </div>

                        <div class="pedido-historico-conteudo">
                            <div class="itens-historico-pedido">
                                <h2>Itens do pedido</h2>
                                <?php if (!$itensValidos || !$itens): ?>
                                    <p class="itens-indisponiveis">Não foi possível carregar os itens deste pedido.</p>
                                <?php else: ?>
                                    <ul>
                                        <?php foreach ($itens as $item):
                                            if (!is_array($item)) {
                                                continue;
                                            }
                                            $nomeItem = (string) ($item['nome'] ?? 'Produto');
                                            $quantidadeItem = (int) ($item['quantidade'] ?? 0);
                                            $precoItem = (float) ($item['preco'] ?? 0);
                                        ?>
                                            <li>
                                                <span><?= $escapar($nomeItem) ?> × <?= $quantidadeItem ?></span>
                                                <strong>R$ <?= number_format($precoItem * $quantidadeItem, 2, ',', '.') ?></strong>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>

                            <dl class="resumo-historico-pedido">
                                <div><dt>Recebimento</dt><dd><?= $escapar($tipoEntrega) ?></dd></div>
                                <?php if ($tipoEntrega === 'Entrega'): ?>
                                    <div><dt>CEP</dt><dd><?= $escapar($cep !== '' ? $cep : 'Não informado') ?></dd></div>
                                <?php endif; ?>
                                <div><dt>Pagamento</dt><dd><?= $escapar($pedido['forma_pagamento'] . ' · ' . $momentoPagamento) ?></dd></div>
                                <div class="total-historico-pedido"><dt>Total</dt><dd>R$ <?= number_format((float) $pedido['total'], 2, ',', '.') ?></dd></div>
                            </dl>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/view/footer.php'; ?>
</body>
</html>
