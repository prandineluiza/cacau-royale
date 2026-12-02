<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensagem' => 'Método não permitido.']);
    exit;
}
if (($_SESSION['tipo_usuario'] ?? '') !== 'usuario' || empty($_SESSION['usuario_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'mensagem' => 'Entre na sua conta para finalizar o pedido.']);
    exit;
}

$origem = parse_url($_SERVER['HTTP_ORIGIN'] ?? '', PHP_URL_HOST);
$hostAtual = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
if ($origem && !hash_equals(strtolower($hostAtual ?: ''), strtolower($origem))) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'mensagem' => 'Origem da solicitação inválida.']);
    exit;
}

$entrada = json_decode(file_get_contents('php://input'), true);
$itensEntrada = $entrada['itens'] ?? null;
$tipoEntregaEntrada = $entrada['tipo_entrega'] ?? '';
$tipoEntregaValido = is_string($tipoEntregaEntrada) && in_array($tipoEntregaEntrada, ['entrega', 'retirada'], true);
$tipoEntrega = $tipoEntregaValido ? $tipoEntregaEntrada : '';
$momentoPagamentoEntrada = $entrada['momento_pagamento'] ?? '';
$momentoPagamentoEsperado = $tipoEntrega === 'retirada' ? 'na_retirada' : 'na_entrega';
$cepEntrada = $entrada['cep'] ?? '';
$cepValido = $tipoEntrega === 'entrega'
    && is_string($cepEntrada)
    && preg_match('/^\d{5}-?\d{3}$/', trim($cepEntrada)) === 1;
$cep = $cepValido ? preg_replace('/\D/', '', $cepEntrada) : '';
$cupom = strtoupper(trim((string) ($entrada['cupom'] ?? '')));
$pagamento = (string) ($entrada['pagamento'] ?? '');
if (!$tipoEntregaValido) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensagem' => 'Selecione entrega ou retirada para o pedido.']);
    exit;
}
if ($tipoEntrega === 'entrega' && !$cepValido) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensagem' => 'Informe um CEP válido com 8 números para receber o pedido.']);
    exit;
}
if (!is_string($momentoPagamentoEntrada) || $momentoPagamentoEntrada !== $momentoPagamentoEsperado) {
    http_response_code(422);
    $mensagemPagamento = $tipoEntrega === 'retirada'
        ? 'Selecione o pagamento na retirada.'
        : 'Selecione o pagamento na entrega.';
    echo json_encode(['ok' => false, 'mensagem' => $mensagemPagamento]);
    exit;
}
if (!is_array($itensEntrada) || !$itensEntrada || count($itensEntrada) > 30 || !in_array($pagamento, ['Pix', 'Cartão'], true) || !in_array($cupom, ['', 'ROYAL10'], true)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensagem' => 'Confira os itens, o pagamento e o cupom.']);
    exit;
}

$itensSolicitados = [];
foreach ($itensEntrada as $item) {
    $codigoEntrada = is_array($item) ? ($item['codigo'] ?? null) : null;
    $quantidadeEntrada = is_array($item) ? ($item['quantidade'] ?? null) : null;
    $codigo = is_string($codigoEntrada) ? trim($codigoEntrada) : '';
    $quantidade = filter_var($quantidadeEntrada, FILTER_VALIDATE_INT);
    if ($codigo === '' || strlen($codigo) > 20 || $quantidade === false || $quantidade < 1 || $quantidade > 99) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'mensagem' => 'Um dos itens do carrinho é inválido.']);
        exit;
    }
    $quantidadeTotal = ($itensSolicitados[$codigo] ?? 0) + $quantidade;
    if ($quantidadeTotal > 99) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'mensagem' => 'A quantidade de um produto não pode ultrapassar 99 unidades.']);
        exit;
    }
    $itensSolicitados[$codigo] = $quantidadeTotal;
}

require_once __DIR__ . '/data/conexao.php';
$usuarioId = (int) $_SESSION['usuario_id'];
$stmt = $conn->prepare('SELECT nome, email FROM usuarios WHERE id_usuario = ? AND tipo_usuario = \'usuario\' LIMIT 1');
$stmt->bind_param('i', $usuarioId);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$cliente) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'mensagem' => 'Entre na sua conta de cliente para finalizar o pedido.']);
    exit;
}

try {
    $conn->begin_transaction();
    $itensPedido = [];
    $subtotal = 0.0;
    foreach ($itensSolicitados as $codigo => $quantidade) {
        $stmt = $conn->prepare('SELECT p.id_produto, p.codigo, p.nome_produto, p.preco, p.imagem, e.quantidade FROM produtos p INNER JOIN estoque e ON e.id_produto = p.id_produto WHERE p.codigo = ? AND p.ativo = 1 FOR UPDATE');
        $stmt->bind_param('s', $codigo);
        $stmt->execute();
        $produto = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$produto) {
            throw new DomainException('Um produto do carrinho não está mais disponível.');
        }
        if ((int) $produto['quantidade'] < $quantidade) {
            throw new DomainException('Estoque insuficiente para ' . $produto['nome_produto'] . '.');
        }
        $stmt = $conn->prepare('UPDATE estoque SET quantidade = quantidade - ? WHERE id_produto = ?');
        $idProduto = (int) $produto['id_produto'];
        $stmt->bind_param('ii', $quantidade, $idProduto);
        $stmt->execute();
        $stmt->close();
        $preco = (float) $produto['preco'];
        $subtotal += $preco * $quantidade;
        $itensPedido[] = [
            'id_produto' => (int) $produto['id_produto'],
            'codigo' => $produto['codigo'],
            'nome' => $produto['nome_produto'],
            'preco' => $preco,
            'quantidade' => $quantidade,
            'imagem' => $produto['imagem'],
        ];
    }

    $frete = $tipoEntrega === 'retirada' ? 0.0 : ($subtotal >= 249 ? 0.0 : 15.0);
    $desconto = $cupom === 'ROYAL10' ? round($subtotal * 0.10, 2) : 0.0;
    $total = max(0, $subtotal + $frete - $desconto);
    $itensPedido[0]['tipo_entrega'] = $tipoEntrega;
    $itensPedido[0]['momento_pagamento'] = $momentoPagamentoEntrada;
    if ($tipoEntrega === 'entrega') {
        $itensPedido[0]['cep'] = $cep;
    }
    $itensPedido[0]['frete'] = $frete;
    $itensPedido[0]['desconto'] = $desconto;
    $itensJson = json_encode($itensPedido, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    $nomeCliente = $cliente['nome'];
    $emailCliente = $cliente['email'];
    $canal = 'online';
    $status = 'pendente';
    $stmt = $conn->prepare('INSERT INTO pedidos (nome_cliente, email_cliente, forma_pagamento, canal, status, total, itens_json) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssds', $nomeCliente, $emailCliente, $pagamento, $canal, $status, $total, $itensJson);
    $stmt->execute();
    $idPedido = $conn->insert_id;
    $stmt->close();
    $conn->commit();
    echo json_encode(['ok' => true, 'pedido' => $idPedido, 'total' => $total]);
} catch (DomainException $falha) {
    $conn->rollback();
    http_response_code(422);
    echo json_encode(['ok' => false, 'mensagem' => $falha->getMessage()]);
} catch (Throwable $falha) {
    $conn->rollback();
    error_log('Falha ao finalizar compra: ' . $falha->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensagem' => 'Não foi possível finalizar o pedido agora.']);
}