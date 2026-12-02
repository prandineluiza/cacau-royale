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
$totalPedidos = 0;
$pedidosAprovados = 0;
$pedidosRecentes = [];
$emailCliente = '';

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
        "SELECT COUNT(*) AS total, COALESCE(SUM(status = 'pago'), 0) AS aprovados
         FROM pedidos
         WHERE email_cliente = ? AND canal = 'online'"
    );
    if (!$stmt) {
        error_log('Falha ao preparar resumo de pedidos do cliente: ' . $conn->error);
        $erroPedidos = 'Não foi possível carregar seus pedidos no momento.';
    } else {
        $stmt->bind_param('s', $emailCliente);
        if (!$stmt->execute()) {
            error_log('Falha ao carregar resumo de pedidos do cliente: ' . $stmt->error);
            $erroPedidos = 'Não foi possível carregar seus pedidos no momento.';
        } else {
            $resumoPedidos = $stmt->get_result()->fetch_assoc();
            $totalPedidos = (int) ($resumoPedidos['total'] ?? 0);
            $pedidosAprovados = (int) ($resumoPedidos['aprovados'] ?? 0);
        }
        $stmt->close();
    }
}

if ($erroPedidos === '') {
    $stmt = $conn->prepare(
        'SELECT p.id_pedido, p.status, p.total, p.itens_json, p.criado_em
         FROM pedidos p
         WHERE p.email_cliente = ? AND p.canal = \'online\'
         ORDER BY p.criado_em DESC
         LIMIT 3'
    );
    if (!$stmt) {
        error_log('Falha ao preparar pedidos recentes do cliente: ' . $conn->error);
        $erroPedidos = 'Não foi possível carregar seus pedidos no momento.';
    } else {
        $stmt->bind_param('s', $emailCliente);
        if (!$stmt->execute()) {
            error_log('Falha ao carregar pedidos recentes do cliente: ' . $stmt->error);
            $erroPedidos = 'Não foi possível carregar seus pedidos no momento.';
        } else {
            $pedidosRecentes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        $stmt->close();
    }
}

$nomeCompleto = trim((string) ($_SESSION['nome'] ?? 'Cliente'));
$primeiroNome = explode(' ', $nomeCompleto)[0] ?: 'Cliente';
$horaAtual = (int) date('G');
$saudacao = $horaAtual < 12 ? 'Bom dia' : ($horaAtual < 18 ? 'Boa tarde' : 'Boa noite');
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
    <title>Minha conta - Cacau Royale</title>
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

    <main class="pagina-cliente">
        <div class="comeco">
            <h1><?= $escapar($saudacao . ', ' . $primeiroNome) ?>.</h1>
            <p>Que bom ter você por aqui. Acompanhe seus pedidos e experiências Royale.</p>
        </div>

        <section class="caixas" aria-label="Resumo dos pedidos">
            <article class="caixa1">
                <p>PEDIDOS</p>
                <h1><?= $totalPedidos ?></h1>
                <p>Pedidos feitos no site</p>
            </article>
            <article class="caixa2">
                <p>APROVADOS</p>
                <h1><?= $pedidosAprovados ?></h1>
                <p>Confirmados pela equipe</p>
            </article>
        </section>

        <div class="meio">
            <h1>Meus pedidos</h1>
            <a href="meus-pedidos.php">Ver todos</a>
        </div>

        <?php if ($erroPedidos !== ''): ?>
            <p class="erro-pedidos-cliente" role="alert"><?= $escapar($erroPedidos) ?></p>
        <?php elseif (!$pedidosRecentes): ?>
            <div class="pedidos-vazio">
                <p>Você ainda não fez pedidos pelo site.</p>
                <a href="compras.php">Explorar produtos</a>
            </div>
        <?php else: ?>
            <section class="pedidos" aria-label="Pedidos recentes">
                <?php foreach ($pedidosRecentes as $pedido):
                    $itens = json_decode($pedido['itens_json'], true);
                    $primeiroItem = is_array($itens) && isset($itens[0]) && is_array($itens[0]) ? $itens[0] : [];
                    $imagem = trim((string) ($primeiroItem['imagem'] ?? ''));
                    $imagem = $imagem !== '' ? $imagem : 'imagens/chocolate.png';
                    $nomeItem = (string) ($primeiroItem['nome'] ?? 'Detalhes do pedido');
                    $quantidadeItem = (int) ($primeiroItem['quantidade'] ?? 0);
                    $estado = $statusPedido[$pedido['status']] ?? $statusPedido['pendente'];
                ?>
                    <article class="pedido">
                        <img src="<?= $escapar($imagem) ?>" alt="" loading="lazy">
                        <div class="informacoes">
                            <h3>Pedido #CR-<?= str_pad((string) $pedido['id_pedido'], 6, '0', STR_PAD_LEFT) ?></h3>
                            <p><?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?> <span>•</span> R$ <?= number_format((float) $pedido['total'], 2, ',', '.') ?></p>
                            <p class="item-pedido-resumo"><?= $escapar($nomeItem) ?><?= $quantidadeItem > 0 ? ' × ' . $quantidadeItem : '' ?></p>
                        </div>
                        <span class="status status-pedido <?= $estado['classe'] ?>"><?= $escapar($estado['label']) ?></span>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

    <section class="banner">
        <div class="conteudo-banner">
            <h3>Especial para você</h3>
            <h2>Novos sabores esperam por você.</h2>
            <a href="telafestividades.php">Explorar coleção</a>
        </div>
    </section>

    <?php include __DIR__ . '/view/footer.php'; ?>
</body>
</html>
