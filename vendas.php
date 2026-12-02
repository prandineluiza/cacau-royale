<?php
require_once __DIR__ . '/data/admin-auth.php';
require_once __DIR__ . '/data/conexao.php';

$erro = '';
$mensagem = $_SESSION['admin_vendas_flash'] ?? '';
unset($_SESSION['admin_vendas_flash']);

$periodosDisponiveis = [
    '7dias' => ['titulo' => '7 dias', 'grafico' => 'Faturamento diário · 7 dias', 'sql' => 'vendido_em >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND vendido_em < DATE_ADD(CURDATE(), INTERVAL 1 DAY)', 'sql_pedido' => 'criado_em >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) AND criado_em < DATE_ADD(CURDATE(), INTERVAL 1 DAY)'],
    '30dias' => ['titulo' => '30 dias', 'grafico' => 'Faturamento diário · 30 dias', 'sql' => 'vendido_em >= DATE_SUB(CURDATE(), INTERVAL 29 DAY) AND vendido_em < DATE_ADD(CURDATE(), INTERVAL 1 DAY)', 'sql_pedido' => 'criado_em >= DATE_SUB(CURDATE(), INTERVAL 29 DAY) AND criado_em < DATE_ADD(CURDATE(), INTERVAL 1 DAY)'],
    'ano' => ['titulo' => 'Este ano', 'grafico' => 'Faturamento mensal · este ano', 'sql' => 'vendido_em >= MAKEDATE(YEAR(CURDATE()), 1) AND vendido_em < DATE_ADD(CURDATE(), INTERVAL 1 DAY)', 'sql_pedido' => 'criado_em >= MAKEDATE(YEAR(CURDATE()), 1) AND criado_em < DATE_ADD(CURDATE(), INTERVAL 1 DAY)'],
];
$periodo = (string) ($_GET['periodo'] ?? '7dias');
if (!isset($periodosDisponiveis[$periodo])) {
    $periodo = '7dias';
}
$configPeriodo = $periodosDisponiveis[$periodo];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'criar_pedido') {
    $nomeCliente = trim((string) ($_POST['nome_cliente'] ?? ''));
    $emailCliente = trim((string) ($_POST['email_cliente'] ?? ''));
    $pagamento = (string) ($_POST['forma_pagamento'] ?? '');
    $canalPedido = (string) ($_POST['canal'] ?? 'online');
    $statusPedido = (string) ($_POST['status'] ?? 'pendente');
    $idsProdutos = $_POST['produto_id'] ?? [];
    $quantidades = $_POST['quantidade'] ?? [];
    $itensSolicitados = [];
    foreach ($idsProdutos as $indice => $id) {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        $quantidade = filter_var($quantidades[$indice] ?? null, FILTER_VALIDATE_INT);
        if ($id && $quantidade && $quantidade > 0) {
            $itensSolicitados[$id] = ($itensSolicitados[$id] ?? 0) + $quantidade;
        }
    }

    if ($nomeCliente === '' || strlen($nomeCliente) > 150 || !filter_var($emailCliente, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe o nome e um e-mail válido para o cliente.';
    } elseif (!in_array($pagamento, ['Pix', 'Cartão', 'Dinheiro', 'Transferência'], true) || !in_array($canalPedido, ['online', 'fisica'], true)) {
        $erro = 'Selecione uma forma de pagamento e um canal válidos.';
    } elseif (!in_array($statusPedido, ['pendente', 'pago'], true) || !$itensSolicitados) {
        $erro = 'Adicione pelo menos um produto com quantidade válida.';
    } else {
        try {
            $conn->begin_transaction();
            $itens = [];
            $totalPedido = 0.0;
            foreach ($itensSolicitados as $idProduto => $quantidade) {
                $stmt = $conn->prepare('SELECT p.codigo, p.nome_produto, p.preco, e.quantidade FROM produtos p INNER JOIN estoque e ON e.id_produto = p.id_produto WHERE p.id_produto = ? AND p.ativo = 1 FOR UPDATE');
                $stmt->bind_param('i', $idProduto);
                $stmt->execute();
                $produto = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                if (!$produto || (int) $produto['quantidade'] < $quantidade) {
                    throw new DomainException('Estoque insuficiente para um ou mais produtos do pedido.');
                }

                $stmt = $conn->prepare('UPDATE estoque SET quantidade = quantidade - ? WHERE id_produto = ?');
                $stmt->bind_param('ii', $quantidade, $idProduto);
                $stmt->execute();
                $stmt->close();
                $preco = (float) $produto['preco'];
                $totalPedido += $preco * $quantidade;
                $itens[] = [
                    'id_produto' => (int) $idProduto,
                    'codigo' => $produto['codigo'],
                    'nome' => $produto['nome_produto'],
                    'preco' => $preco,
                    'quantidade' => $quantidade,
                ];
            }

            $itensJson = json_encode($itens, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $stmt = $conn->prepare('INSERT INTO pedidos (nome_cliente, email_cliente, forma_pagamento, canal, status, total, itens_json) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('sssssds', $nomeCliente, $emailCliente, $pagamento, $canalPedido, $statusPedido, $totalPedido, $itensJson);
            $stmt->execute();
            $idPedido = $conn->insert_id;
            $stmt->close();

            if ($statusPedido === 'pago') {
                $stmt = $conn->prepare('INSERT INTO vendas (id_pedido, total, forma_pagamento, canal) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('idss', $idPedido, $totalPedido, $pagamento, $canalPedido);
                $stmt->execute();
                $stmt->close();
            }
            $conn->commit();
            $_SESSION['admin_vendas_flash'] = 'Pedido #' . str_pad((string) $idPedido, 6, '0', STR_PAD_LEFT) . ' registrado.';
            header('Location: vendas.php?periodo=' . rawurlencode($periodo));
            exit;
        } catch (DomainException $falha) {
            $conn->rollback();
            $erro = $falha->getMessage();
        } catch (Throwable $falha) {
            $conn->rollback();
            error_log('Falha ao registrar pedido: ' . $falha->getMessage());
            $erro = 'Não foi possível registrar o pedido.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'atualizar_pedido') {
    $idPedido = filter_input(INPUT_POST, 'id_pedido', FILTER_VALIDATE_INT);
    $novoStatus = (string) ($_POST['novo_status'] ?? '');
    if (!$idPedido || !in_array($novoStatus, ['pago', 'cancelado'], true)) {
        $erro = 'Ação de pedido inválida.';
    } else {
        try {
            $conn->begin_transaction();
            $stmt = $conn->prepare('SELECT status, total, forma_pagamento, canal, itens_json FROM pedidos WHERE id_pedido = ? FOR UPDATE');
            $stmt->bind_param('i', $idPedido);
            $stmt->execute();
            $pedido = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$pedido) {
                throw new DomainException('Pedido não encontrado.');
            }

            $itens = json_decode($pedido['itens_json'], true, 512, JSON_THROW_ON_ERROR);
            $statusAnterior = $pedido['status'];
            if ($statusAnterior !== $novoStatus) {
                if ($novoStatus === 'cancelado' && $statusAnterior !== 'cancelado') {
                    foreach ($itens as $item) {
                        $stmt = $conn->prepare('UPDATE estoque SET quantidade = quantidade + ? WHERE id_produto = ?');
                        $stmt->bind_param('ii', $item['quantidade'], $item['id_produto']);
                        $stmt->execute();
                        $stmt->close();
                    }
                    $stmt = $conn->prepare("UPDATE vendas SET status = 'estornada' WHERE id_pedido = ?");
                    $stmt->bind_param('i', $idPedido);
                    $stmt->execute();
                    $stmt->close();
                } elseif ($novoStatus === 'pago' && $statusAnterior === 'cancelado') {
                    foreach ($itens as $item) {
                        $stmt = $conn->prepare('UPDATE estoque SET quantidade = quantidade - ? WHERE id_produto = ? AND quantidade >= ?');
                        $stmt->bind_param('iii', $item['quantidade'], $item['id_produto'], $item['quantidade']);
                        $stmt->execute();
                        $reservado = $stmt->affected_rows === 1;
                        $stmt->close();
                        if (!$reservado) {
                            throw new DomainException('Estoque insuficiente para reativar este pedido.');
                        }
                    }
                }

                $stmt = $conn->prepare('UPDATE pedidos SET status = ? WHERE id_pedido = ?');
                $stmt->bind_param('si', $novoStatus, $idPedido);
                $stmt->execute();
                $stmt->close();

                if ($novoStatus === 'pago') {
                    $totalVenda = (float) $pedido['total'];
                    $formaPagamentoVenda = $pedido['forma_pagamento'];
                    $canalVenda = $pedido['canal'];
                    $stmt = $conn->prepare("INSERT INTO vendas (id_pedido, total, forma_pagamento, canal, status) VALUES (?, ?, ?, ?, 'confirmada') ON DUPLICATE KEY UPDATE total = VALUES(total), forma_pagamento = VALUES(forma_pagamento), canal = VALUES(canal), status = 'confirmada', vendido_em = CURRENT_TIMESTAMP");
                    $stmt->bind_param('idss', $idPedido, $totalVenda, $formaPagamentoVenda, $canalVenda);
                    $stmt->execute();
                    $stmt->close();
                }
            }
            $conn->commit();
            $_SESSION['admin_vendas_flash'] = $novoStatus === 'pago' ? 'Pagamento confirmado.' : 'Pedido cancelado e estoque devolvido.';
            header('Location: vendas.php?periodo=' . rawurlencode($periodo));
            exit;
        } catch (DomainException $falha) {
            $conn->rollback();
            $erro = $falha->getMessage();
        } catch (Throwable $falha) {
            $conn->rollback();
            error_log('Falha ao atualizar pedido: ' . $falha->getMessage());
            $erro = 'Não foi possível atualizar o pedido.';
        }
    }
}

$filtroVendas = $configPeriodo['sql'];
$filtroPedidos = $configPeriodo['sql_pedido'];
$resumo = $conn->query("SELECT COALESCE(SUM(total), 0) AS faturamento, COUNT(*) AS quantidade, COALESCE(AVG(total), 0) AS ticket FROM vendas WHERE status = 'confirmada' AND {$filtroVendas}")->fetch_assoc();
$pendentes = (int) $conn->query("SELECT COUNT(*) AS total FROM pedidos WHERE status = 'pendente' AND {$filtroPedidos}")->fetch_assoc()['total'];
$pedidos = $conn->query('SELECT id_pedido, nome_cliente, email_cliente, forma_pagamento, canal, status, total, itens_json, criado_em FROM pedidos ORDER BY criado_em DESC LIMIT 40')->fetch_all(MYSQLI_ASSOC);
$entregas = $conn->query("SELECT id_pedido, nome_cliente, email_cliente, forma_pagamento, status, itens_json, criado_em FROM pedidos WHERE canal = 'online' AND itens_json LIKE '%\"tipo_entrega\":\"entrega\"%' ORDER BY criado_em DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);
$vendas = $conn->query('SELECT v.id_venda, v.id_pedido, v.total, v.forma_pagamento, v.canal, v.status, v.vendido_em, p.nome_cliente FROM vendas v JOIN pedidos p ON p.id_pedido = v.id_pedido ORDER BY v.vendido_em DESC LIMIT 20')->fetch_all(MYSQLI_ASSOC);
$produtosAtivos = $conn->query('SELECT id_produto, codigo, nome_produto, preco FROM produtos WHERE ativo = 1 ORDER BY nome_produto')->fetch_all(MYSQLI_ASSOC);

$vendasCanal = $conn->query("SELECT canal, COALESCE(SUM(total), 0) AS total FROM vendas WHERE status = 'confirmada' AND {$filtroVendas} GROUP BY canal")->fetch_all(MYSQLI_ASSOC);
$totaisCanal = ['online' => 0.0, 'fisica' => 0.0];
foreach ($vendasCanal as $linhaCanal) {
    $totaisCanal[$linhaCanal['canal']] = (float) $linhaCanal['total'];
}
$totalCanais = $totaisCanal['online'] + $totaisCanal['fisica'];
$percentualOnline = $totalCanais > 0 ? (int) round($totaisCanal['online'] / $totalCanais * 100) : 0;
$percentualFisico = $totalCanais > 0 ? 100 - $percentualOnline : 0;
$dataReferencia = new DateTimeImmutable($conn->query('SELECT CURDATE() AS hoje')->fetch_assoc()['hoje']);

$buckets = [];
if ($periodo === 'ano') {
    $labelsMes = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    $mesAtual = (int) $dataReferencia->format('n');
    for ($mes = 1; $mes <= $mesAtual; $mes++) {
        $chave = sprintf('%s-%02d', $dataReferencia->format('Y'), $mes);
        $buckets[$chave] = ['label' => $labelsMes[$mes - 1], 'total' => 0.0];
    }
    $agrupamentoGrafico = "DATE_FORMAT(vendido_em, '%Y-%m')";
} else {
    $diasPeriodo = $periodo === '7dias' ? 7 : 30;
    $dataInicio = $dataReferencia->modify('-' . ($diasPeriodo - 1) . ' days');
    $diasSemana = ['DOM', 'SEG', 'TER', 'QUA', 'QUI', 'SEX', 'SAB'];
    for ($dia = 0; $dia < $diasPeriodo; $dia++) {
        $dataBucket = $dataInicio->modify('+' . $dia . ' days');
        $chave = $dataBucket->format('Y-m-d');
        $buckets[$chave] = ['label' => $periodo === '7dias' ? $diasSemana[(int) $dataBucket->format('w')] : $dataBucket->format('d/m'), 'total' => 0.0];
    }
    $agrupamentoGrafico = 'DATE(vendido_em)';
}
$serieGrafico = $conn->query("SELECT {$agrupamentoGrafico} AS bucket, COALESCE(SUM(total), 0) AS total FROM vendas WHERE status = 'confirmada' AND {$filtroVendas} GROUP BY bucket ORDER BY bucket")->fetch_all(MYSQLI_ASSOC);
foreach ($serieGrafico as $ponto) {
    if (isset($buckets[$ponto['bucket']])) {
        $buckets[$ponto['bucket']]['total'] = (float) $ponto['total'];
    }
}
$maiorBucket = max(1.0, ...array_column($buckets, 'total'));
$totalGrafico = array_sum(array_column($buckets, 'total'));
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos e vendas</title>
    <link rel="stylesheet" href="css/vendas.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/padrao.css">
</head>
<body>
    <?php include __DIR__ . '/view/header.php' ?>
    <main class="admin-vendas">
        <header class="titulo-admin-vendas">
            <div>
                <p>COMERCIAL</p>
                <h1>Vendas</h1>
            </div>
            <nav class="periodos-vendas" aria-label="Período do relatório">
                <a class="<?= $periodo === '7dias' ? 'selecionado' : '' ?>" href="?periodo=7dias">7 DIAS</a>
                <a class="<?= $periodo === '30dias' ? 'selecionado' : '' ?>" href="?periodo=30dias">30 DIAS</a>
                <a class="<?= $periodo === 'ano' ? 'selecionado' : '' ?>" href="?periodo=ano">ESTE ANO</a>
            </nav>
        </header>

        <?php if ($erro !== ''): ?><p class="aviso-vendas erro" role="alert"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
        <?php if ($mensagem !== ''): ?><p class="aviso-vendas sucesso" role="status"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>

        <section class="resumo-vendas-admin" aria-label="Resumo de <?= htmlspecialchars($configPeriodo['titulo'], ENT_QUOTES, 'UTF-8') ?>">
            <article><span>FATURAMENTO</span><strong>R$ <?= number_format((float) $resumo['faturamento'], 2, ',', '.') ?></strong><small>Período: <?= htmlspecialchars($configPeriodo['titulo'], ENT_QUOTES, 'UTF-8') ?></small></article>
            <article><span>VENDAS CONCLUÍDAS</span><strong><?= (int) $resumo['quantidade'] ?></strong><small>Pagamentos confirmados</small></article>
            <article><span>TICKET MÉDIO</span><strong>R$ <?= number_format((float) $resumo['ticket'], 2, ',', '.') ?></strong><small>Valor médio por venda</small></article>
            <article><span>AGUARDANDO PAGAMENTO</span><strong><?= $pendentes ?></strong><small>Pedidos no período</small></article>
        </section>

        <section class="painel-graficos-vendas" id="painel-vendas">
            <article class="grafico-vendas-real">
                <div class="cabecalho-painel-vendas">
                    <div><h2>Desempenho de vendas</h2><p><?= htmlspecialchars($configPeriodo['grafico'], ENT_QUOTES, 'UTF-8') ?></p></div>
                    <div class="total-grafico"><span>TOTAL</span><strong>R$ <?= number_format($totalGrafico, 2, ',', '.') ?></strong></div>
                </div>
                <div class="barras-vendas" role="img" aria-label="Faturamento no período selecionado">
                    <?php foreach ($buckets as $bucket):
                        $altura = $bucket['total'] > 0 ? max(3, (int) round($bucket['total'] / $maiorBucket * 100)) : 0;
                    ?>
                        <div class="barra-venda-item" title="<?= htmlspecialchars($bucket['label'], ENT_QUOTES, 'UTF-8') ?>: R$ <?= number_format($bucket['total'], 2, ',', '.') ?>">
                            <div class="barra-venda" style="height: <?= $altura ?>%"></div>
                            <span><?= htmlspecialchars($bucket['label'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>
            <article class="canais-vendas-real">
                <div class="cabecalho-painel-vendas"><div><h2>Canais de venda</h2><p>Distribuição no período selecionado</p></div></div>
                <div class="resumo-canais-vendas">
                    <div class="grafico-canal-real" style="--online: <?= $percentualOnline ?>%"><div><?= $percentualOnline ?>%</div></div>
                    <div class="legenda-canais-real">
                        <p><span>Loja online</span><strong>R$ <?= number_format($totaisCanal['online'], 2, ',', '.') ?></strong></p>
                        <p><span>Loja física</span><strong>R$ <?= number_format($totaisCanal['fisica'], 2, ',', '.') ?></strong></p>
                        <small><?= $percentualFisico ?>% das vendas no período vieram da loja física.</small>
                    </div>
                </div>
            </article>
        </section>

        <section class="painel-vendas">
            <div class="cabecalho-painel-vendas"><div><h2>Registrar pedido</h2><p>Os itens são reservados do estoque ao registrar.</p></div></div>
            <?php if (!$produtosAtivos): ?>
                <p class="aviso-vendas">Cadastre e ative produtos antes de registrar pedidos.</p>
            <?php else: ?>
                <form method="post" id="form-pedido" class="form-pedido">
                    <input type="hidden" name="acao" value="criar_pedido">
                    <div class="campos-cliente-pedido">
                        <label>Nome do cliente<input type="text" name="nome_cliente" maxlength="150" required></label>
                        <label>E-mail do cliente<input type="email" name="email_cliente" maxlength="150" required></label>
                        <label>Pagamento<select name="forma_pagamento" required><option value="">Selecione</option><option>Pix</option><option>Cartão</option><option>Dinheiro</option><option>Transferência</option></select></label>
                        <label>Canal<select name="canal" required><option value="online">Loja online</option><option value="fisica">Loja física</option></select></label>
                        <label>Status inicial<select name="status" required><option value="pendente">Pendente</option><option value="pago">Pago</option></select></label>
                    </div>
                    <div class="itens-pedido" id="itens-pedido">
                        <div class="linha-item-pedido">
                            <label>Produto<select name="produto_id[]" class="seletor-produto" required><option value="">Selecione um produto</option><?php foreach ($produtosAtivos as $produto): ?><option value="<?= (int) $produto['id_produto'] ?>" data-preco="<?= htmlspecialchars((string) $produto['preco'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($produto['codigo'] . ' · ' . $produto['nome_produto'] . ' — R$ ' . number_format((float) $produto['preco'], 2, ',', '.'), ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></label>
                            <label>Quantidade<input type="number" name="quantidade[]" min="1" step="1" value="1" required></label>
                            <button type="button" class="remover-item-pedido" aria-label="Remover item">Remover</button>
                        </div>
                    </div>
                    <div class="acoes-form-pedido"><button type="button" id="adicionar-item-pedido">Adicionar produto</button><button type="submit" class="registrar-pedido">Registrar pedido</button></div>
                </form>
            <?php endif; ?>
        </section>

        <section class="painel-vendas">
            <div class="cabecalho-painel-vendas"><div><h2>Controle de entregas</h2><p>Últimos 10 pedidos do site com entrega. O status exibido é o status do pedido.</p></div></div>
            <div class="tabela-entregas">
                <div class="linha-entrega linha-entrega-titulo"><span>Pedido e cliente</span><span>CEP de entrega</span><span>Data</span><span>Pagamento</span><span>Status do pedido</span></div>
                <?php if (!$entregas): ?><p class="vazio-vendas">Ainda não há pedidos do site com entrega.</p><?php endif; ?>
                <?php foreach ($entregas as $entrega):
                    $itensEntrega = json_decode($entrega['itens_json'], true) ?: [];
                    $primeiroItemEntrega = $itensEntrega[0] ?? [];
                    $cepEntrega = (string) ($primeiroItemEntrega['cep'] ?? '');
                    if (preg_match('/^\d{8}$/', $cepEntrega)) {
                        $cepEntrega = substr($cepEntrega, 0, 5) . '-' . substr($cepEntrega, 5);
                    }
                    $momentoPagamentoEntrega = match ($primeiroItemEntrega['momento_pagamento'] ?? '') {
                        'na_entrega' => 'na entrega',
                        default => 'a combinar',
                    };
                    $statusEntrega = match ($entrega['status']) {
                        'pago' => ['Pago', 'pago'],
                        'cancelado' => ['Cancelado', 'cancelado'],
                        default => ['Pendente', 'pendente'],
                    };
                ?>
                    <div class="linha-entrega">
                        <div><strong>#CR-<?= str_pad((string) $entrega['id_pedido'], 6, '0', STR_PAD_LEFT) ?></strong><small><?= htmlspecialchars($entrega['nome_cliente'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($entrega['email_cliente'], ENT_QUOTES, 'UTF-8') ?></small></div>
                        <span><?= htmlspecialchars($cepEntrega !== '' ? $cepEntrega : 'Não informado', ENT_QUOTES, 'UTF-8') ?></span>
                        <span><?= date('d/m/Y H:i', strtotime($entrega['criado_em'])) ?></span>
                        <span><?= htmlspecialchars($entrega['forma_pagamento'] . ' · ' . $momentoPagamentoEntrega, ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="status-pedido <?= $statusEntrega[1] ?>"><?= htmlspecialchars($statusEntrega[0], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="painel-vendas">
            <div class="cabecalho-painel-vendas"><div><h2>Pedidos recentes</h2><p>Confirme pagamentos ou cancele pedidos para devolver os itens ao estoque.</p></div></div>
            <div class="tabela-pedidos">
                <div class="linha-pedido linha-pedido-titulo"><span>Pedido e cliente</span><span>Itens</span><span>Data</span><span>Pagamento</span><span>Total</span><span>Status / ação</span></div>
                <?php if (!$pedidos): ?><p class="vazio-vendas">Ainda não há pedidos registrados.</p><?php endif; ?>
                <?php foreach ($pedidos as $pedido):
                    $itens = json_decode($pedido['itens_json'], true) ?: [];
                    $resumoItens = implode(', ', array_map(static fn($item) => $item['nome'] . ' × ' . $item['quantidade'], $itens));
                    $primeiroItem = $itens[0] ?? [];
                    $tipoEntregaPedido = ($primeiroItem['tipo_entrega'] ?? 'entrega') === 'retirada' ? 'Retirada na loja' : 'Entrega';
                    $momentoPagamentoPedido = match ($primeiroItem['momento_pagamento'] ?? '') {
                        'na_retirada' => 'Pagar na retirada',
                        'na_entrega' => 'Pagar na entrega',
                        default => 'Pagamento a combinar',
                    };
                    $cepEntregaPedido = $tipoEntregaPedido === 'Entrega' && !empty($primeiroItem['cep'])
                        ? ' · CEP ' . $primeiroItem['cep']
                        : '';
                    $statusClasse = $pedido['status'] === 'pago' ? 'pago' : ($pedido['status'] === 'cancelado' ? 'cancelado' : 'pendente');
                ?>
                    <div class="linha-pedido">
                        <div><strong>#CR-<?= str_pad((string) $pedido['id_pedido'], 6, '0', STR_PAD_LEFT) ?></strong><small><?= htmlspecialchars($pedido['nome_cliente'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($pedido['email_cliente'], ENT_QUOTES, 'UTF-8') ?></small></div>
                        <span><?= htmlspecialchars($resumoItens, ENT_QUOTES, 'UTF-8') ?></span>
                        <span><?= date('d/m/Y H:i', strtotime($pedido['criado_em'])) ?></span>
                        <span><?= $pedido['canal'] === 'fisica' ? 'Loja física' : 'Loja online' ?> · <?= htmlspecialchars($pedido['forma_pagamento'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($momentoPagamentoPedido, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($tipoEntregaPedido . $cepEntregaPedido, ENT_QUOTES, 'UTF-8') ?></span>
                        <strong>R$ <?= number_format((float) $pedido['total'], 2, ',', '.') ?></strong>
                        <div class="status-acao-pedido"><span class="status-pedido <?= $statusClasse ?>"><?= htmlspecialchars(ucfirst($pedido['status']), ENT_QUOTES, 'UTF-8') ?></span>
                            <?php if ($pedido['status'] !== 'cancelado'): ?>
                                <form method="post"><input type="hidden" name="acao" value="atualizar_pedido"><input type="hidden" name="id_pedido" value="<?= (int) $pedido['id_pedido'] ?>"><select name="novo_status" aria-label="Atualizar status do pedido" required><option value="" selected disabled>Atualizar</option><option value="pago">Confirmar pagamento</option><option value="cancelado">Cancelar</option></select><button type="submit">Salvar</button></form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="painel-vendas">
            <div class="cabecalho-painel-vendas"><div><h2>Vendas registradas</h2><p>Pagamentos confirmados e estornos.</p></div></div>
            <div class="tabela-pedidos">
                <div class="linha-pedido linha-venda-titulo"><span>Venda / pedido</span><span>Cliente</span><span>Data</span><span>Pagamento</span><span>Total</span><span>Status</span></div>
                <?php if (!$vendas): ?><p class="vazio-vendas">Ainda não há vendas confirmadas.</p><?php endif; ?>
                <?php foreach ($vendas as $venda): ?>
                    <div class="linha-pedido linha-venda">
                        <span>V<?= (int) $venda['id_venda'] ?> · #CR-<?= str_pad((string) $venda['id_pedido'], 6, '0', STR_PAD_LEFT) ?></span>
                        <span><?= htmlspecialchars($venda['nome_cliente'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span><?= date('d/m/Y H:i', strtotime($venda['vendido_em'])) ?></span>
                        <span><?= $venda['canal'] === 'fisica' ? 'Loja física' : 'Loja online' ?> · <?= htmlspecialchars($venda['forma_pagamento'], ENT_QUOTES, 'UTF-8') ?></span>
                        <strong>R$ <?= number_format((float) $venda['total'], 2, ',', '.') ?></strong>
                        <span class="status-pedido <?= $venda['status'] === 'confirmada' ? 'pago' : 'cancelado' ?>"><?= $venda['status'] === 'confirmada' ? 'Confirmada' : 'Estornada' ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <script>
        const containerItensPedido = document.getElementById('itens-pedido');
        const botaoAdicionarItem = document.getElementById('adicionar-item-pedido');
        const modeloItemPedido = containerItensPedido?.firstElementChild?.cloneNode(true);
        botaoAdicionarItem?.addEventListener('click', () => {
            const novoItem = modeloItemPedido.cloneNode(true);
            novoItem.querySelector('select').selectedIndex = 0;
            novoItem.querySelector('input').value = '1';
            containerItensPedido.appendChild(novoItem);
        });
        containerItensPedido?.addEventListener('click', (evento) => {
            if (evento.target.closest('.remover-item-pedido') && containerItensPedido.children.length > 1) {
                evento.target.closest('.linha-item-pedido').remove();
            }
        });
    </script>
</body>
</html>
