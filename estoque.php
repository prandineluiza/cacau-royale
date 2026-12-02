<?php
require_once __DIR__ . '/data/admin-auth.php';
require_once __DIR__ . '/data/conexao.php';
require_once __DIR__ . '/data/imagens-produtos.php';

$mensagem = $_SESSION['estoque_flash'] ?? '';
unset($_SESSION['estoque_flash']);
$requisicaoAjax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'ajustar') {
    $idProduto = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
    $acao = $_POST['movimento'] ?? '';
    $delta = $acao === 'adicionar' ? 1 : ($acao === 'remover' ? -1 : 0);
    if ($idProduto && $delta !== 0) {
        try {
            $stmt = $conn->prepare('UPDATE estoque SET quantidade = GREATEST(quantidade + ?, 0) WHERE id_produto = ?');
            $stmt->bind_param('ii', $delta, $idProduto);
            $stmt->execute();
            $stmt->close();
            $stmt = $conn->prepare('SELECT quantidade, quantidade_minima FROM estoque WHERE id_produto = ?');
            $stmt->bind_param('i', $idProduto);
            $stmt->execute();
            $estoqueAtual = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($requisicaoAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => true, 'quantidade' => (int) $estoqueAtual['quantidade'], 'minimo' => (int) $estoqueAtual['quantidade_minima']]);
                exit;
            }
            $_SESSION['estoque_flash'] = 'Estoque atualizado.';
            header('Location: estoque.php');
            exit;
        } catch (Throwable $falha) {
            error_log('Falha ao ajustar estoque: ' . $falha->getMessage());
            if ($requisicaoAjax) {
                http_response_code(400);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['ok' => false, 'mensagem' => 'Não foi possível atualizar o estoque.']);
                exit;
            }
            $mensagem = 'Não foi possível atualizar o estoque.';
        }
    }
}

$produtos = $conn->query('SELECT p.id_produto, p.codigo, p.nome_produto, p.imagem, p.ativo, COALESCE(e.quantidade, 0) AS quantidade, COALESCE(e.quantidade_minima, 5) AS quantidade_minima FROM produtos p LEFT JOIN estoque e ON e.id_produto = p.id_produto ORDER BY p.nome_produto')->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque</title>
    <link rel="stylesheet" href="css/estoque.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/padrao.css">
</head>
<body>
    <?php include __DIR__ . '/view/header.php' ?>

    <main class="admin-estoque">
        <div class="info">
            <h1>Estoque</h1>
            <h4>Acompanhe as unidades e atualize o saldo dos produtos.</h4>
        </div>
        <hr>

        <?php if ($mensagem !== ''): ?>
            <p class="mensagem-admin" role="status"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <div class="filtros-estoque">
            <div class="botoes">
                <button class="botao filtro-estoque ativo" type="button" data-filtro="todos">Todos</button>
                <button class="botao filtro-estoque" type="button" data-filtro="baixo">Estoque baixo</button>
                <button class="botao filtro-estoque" type="button" data-filtro="normal">Estoque normal</button>
            </div>
            <label class="pesquisa">
                <span aria-hidden="true">⌕</span>
                <input id="pesquisar-estoque" type="search" placeholder="Pesquisar produto" aria-label="Pesquisar produto">
            </label>
        </div>

        <div class="lista-estoque">
            <?php if (!$produtos): ?>
                <p class="vazio-admin">Cadastre produtos para começar a controlar o estoque.</p>
            <?php endif; ?>
            <?php foreach ($produtos as $produto):
                $quantidade = (int) $produto['quantidade'];
                $minimo = (int) $produto['quantidade_minima'];
                $limite = max(1, $minimo * 2, $quantidade);
                $percentual = min(100, (int) round(($quantidade / $limite) * 100));
                $baixo = $quantidade <= $minimo;
            ?>
                <?php $nomeBusca = function_exists('mb_strtolower') ? mb_strtolower($produto['nome_produto'], 'UTF-8') : strtolower($produto['nome_produto']); ?>
                <article class="card-estoque" data-nome="<?= htmlspecialchars($nomeBusca, ENT_QUOTES, 'UTF-8') ?>" data-status="<?= $baixo ? 'baixo' : 'normal' ?>">
                    <div class="produto-topo">
                        <img src="<?= htmlspecialchars(imagemProdutoCacau($produto), ENT_QUOTES, 'UTF-8') ?>" class="produto-img" alt="<?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="produto-info">
                            <h2><?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p class="codigo"><?= htmlspecialchars($produto['codigo'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p class="quantidade"><strong><?= $quantidade ?></strong> <?= $quantidade === 1 ? 'unidade' : 'unidades' ?></p>
                        </div>
                        <span class="status <?= $baixo ? 'baixo' : 'normal' ?>"><?= $baixo ? 'Baixo' : 'Normal' ?></span>
                    </div>

                    <label class="barra-container" aria-label="Nível de estoque de <?= htmlspecialchars($produto['nome_produto'], ENT_QUOTES, 'UTF-8') ?>">
                        <input type="range" min="0" max="<?= $limite ?>" value="<?= min($quantidade, $limite) ?>" disabled style="--percentual: <?= $percentual ?>%">
                    </label>

                    <div class="produto-rodape">
                        <p class="estoque-minimo">Estoque mínimo: <?= $minimo ?> unidades</p>
                        <div class="controles">
                            <form method="post" class="ajuste-estoque">
                                <input type="hidden" name="acao" value="ajustar">
                                <input type="hidden" name="id_produto" value="<?= (int) $produto['id_produto'] ?>">
                                <button class="btn-menos" type="submit" name="movimento" value="remover" aria-label="Remover uma unidade">−</button>
                                <button class="btn-mais" type="submit" name="movimento" value="adicionar">Adicionar unidade +</button>
                            </form>
                            <a class="btn-editar" href="editar-produto.php?id=<?= (int) $produto['id_produto'] ?>">EDITAR</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </main>

    <script>
        const cardsEstoque = [...document.querySelectorAll('.card-estoque')];
        let filtroEstoqueAtual = 'todos';
        const buscaEstoque = document.getElementById('pesquisar-estoque');

        function atualizarListaEstoque() {
            const busca = (buscaEstoque?.value || '').toLocaleLowerCase('pt-BR');
            cardsEstoque.forEach((card) => {
                const combinaBusca = card.dataset.nome.includes(busca);
                const combinaFiltro = filtroEstoqueAtual === 'todos' || card.dataset.status === filtroEstoqueAtual;
                card.hidden = !(combinaBusca && combinaFiltro);
            });
        }

        document.querySelectorAll('.filtro-estoque').forEach((botao) => {
            botao.addEventListener('click', () => {
                filtroEstoqueAtual = botao.dataset.filtro;
                document.querySelectorAll('.filtro-estoque').forEach((item) => item.classList.toggle('ativo', item === botao));
                atualizarListaEstoque();
            });
        });
        buscaEstoque?.addEventListener('input', atualizarListaEstoque);

        document.querySelectorAll('.ajuste-estoque').forEach((formulario) => {
            formulario.addEventListener('submit', async (evento) => {
                evento.preventDefault();
                const botao = evento.submitter;
                const dados = new FormData(formulario);
                dados.set('movimento', botao.value);
                botao.disabled = true;
                try {
                    const resposta = await fetch(window.location.href, {
                        method: 'POST',
                        body: dados,
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const resultado = await resposta.json();
                    if (!resposta.ok || !resultado.ok) throw new Error(resultado.mensagem || 'Falha ao atualizar estoque.');

                    const card = formulario.closest('.card-estoque');
                    const quantidade = resultado.quantidade;
                    const minimo = resultado.minimo;
                    const limite = Math.max(1, minimo * 2, quantidade);
                    const faixa = card.querySelector('input[type="range"]');
                    faixa.max = limite;
                    faixa.value = Math.min(quantidade, limite);
                    faixa.style.setProperty('--percentual', `${Math.min(100, Math.round(quantidade / limite * 100))}%`);
                    const textoQuantidade = card.querySelector('.quantidade');
                    textoQuantidade.innerHTML = `<strong>${quantidade}</strong> ${quantidade === 1 ? 'unidade' : 'unidades'}`;
                    const baixo = quantidade <= minimo;
                    card.dataset.status = baixo ? 'baixo' : 'normal';
                    const etiquetaStatus = card.querySelector('.status');
                    etiquetaStatus.classList.toggle('baixo', baixo);
                    etiquetaStatus.classList.toggle('normal', !baixo);
                    etiquetaStatus.textContent = baixo ? 'Baixo' : 'Normal';
                    atualizarListaEstoque();

                    let aviso = document.querySelector('.mensagem-admin');
                    if (!aviso) {
                        aviso = document.createElement('p');
                        aviso.className = 'mensagem-admin';
                        aviso.setAttribute('role', 'status');
                        document.querySelector('.admin-estoque').prepend(aviso);
                    }
                    aviso.textContent = 'Estoque atualizado.';
                } catch (erro) {
                    window.alert(erro.message);
                } finally {
                    botao.disabled = false;
                }
            });
        });
    </script>
</body>
</html>
