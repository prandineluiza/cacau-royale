<?php
// Inicie a sessão somente se ela ainda não estiver ativa.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$tipoSessao = strtolower(trim((string) ($_SESSION['tipo_usuario'] ?? '')));
$tipoUsuario = match ($tipoSessao) {
    'administrador', 'admin' => 'administrador',
    'usuario', 'cliente', 'user' => 'usuario',
    default => 'visitante',
};

$estaAutenticado = !empty($_SESSION['usuario_id']);
if (!$estaAutenticado) {
    $tipoUsuario = 'visitante';
}

$nomeUsuario = trim((string) ($_SESSION['nome'] ?? ''));
$inicialUsuario = 'A';
if ($nomeUsuario !== '') {
    $inicialUsuario = function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($nomeUsuario, 0, 1, 'UTF-8'), 'UTF-8')
        : strtoupper(substr($nomeUsuario, 0, 1));
}
$paginaAtual = basename($_SERVER['PHP_SELF']);

function classeAtiva(string $paginaAtual, string $arquivo): string
{
    return $paginaAtual === $arquivo ? 'ativo' : '';
}

$classePerfil = $tipoUsuario === 'administrador'
    ? 'cabecalho--admin'
    : ($tipoUsuario === 'usuario' ? 'cabecalho--cliente' : 'cabecalho--visitante');
?>

<?php if ($tipoUsuario === 'usuario'): ?>
    <div class="aviso-frete">Frete grátis nas compras acima de R$ 249</div>
<?php endif; ?>

<header class="cabecalho <?= $classePerfil ?>">
    <a href="inicio.php" class="logo" aria-label="Cacau Royale — início">
        <img src="imagens/logo.png" alt="Cacau Royale">
    </a>

    <?php if ($tipoUsuario === 'administrador'): ?>
        <nav class="menu" aria-label="Menu administrativo">
            <a href="geral.php" class="<?= classeAtiva($paginaAtual, 'geral.php') ?>">Geral</a>
            <a href="vendas.php" class="<?= classeAtiva($paginaAtual, 'vendas.php') ?>">Vendas</a>
            <a href="produtos.php" class="<?= classeAtiva($paginaAtual, 'produtos.php') ?>">Produtos</a>
            <a href="estoque.php" class="<?= classeAtiva($paginaAtual, 'estoque.php') ?>">Estoque</a>
            <a href="validades.php" class="<?= classeAtiva($paginaAtual, 'validades.php') ?>">Validades</a>
        </nav>

        <div class="icones">
            <a class="loja-b" href="inicio.php">Loja</a>
            <details class="menu-conta">
                <summary class="avatar-adm" aria-label="Opções da conta">
                    <span aria-hidden="true"><?= htmlspecialchars($inicialUsuario, ENT_QUOTES, 'UTF-8') ?></span>
                </summary>
                <div class="menu-conta-opcoes">
                    <p class="menu-conta-identidade">
                        <?= htmlspecialchars($nomeUsuario !== '' ? $nomeUsuario : 'Administrador', ENT_QUOTES, 'UTF-8') ?>
                        <small>Administrador</small>
                    </p>
                    <a href="teladadospessoais.php">Meus dados</a>
                    <a href="sair.php?trocar=1">Trocar perfil</a>
                    <a href="sair.php">Sair</a>
                </div>
            </details>
        </div>
    <?php else: ?>
        <nav class="menu" aria-label="Navegação principal">
            <a href="inicio.php" class="<?= classeAtiva($paginaAtual, 'inicio.php') ?>">Início</a>
            <a href="sobrenos.php" class="<?= classeAtiva($paginaAtual, 'sobrenos.php') ?>">Sobre</a>
            <a href="telafestividades.php" class="<?= classeAtiva($paginaAtual, 'telafestividades.php') ?>">Festividades</a>
            <a href="compras.php" class="<?= classeAtiva($paginaAtual, 'compras.php') ?>">Compras</a>
        </nav>

        <div class="icones">
            <?php if ($tipoUsuario === 'usuario'): ?>
                <details class="menu-conta">
                    <summary aria-label="Opções da conta">
                        <img src="imagens/Logo header 2.png" alt="">
                    </summary>
                    <div class="menu-conta-opcoes">
                        <p class="menu-conta-identidade">
                            <?= htmlspecialchars($nomeUsuario !== '' ? $nomeUsuario : 'Cliente', ENT_QUOTES, 'UTF-8') ?>
                            <small>Cliente</small>
                        </p>
                        <a href="cliente.php" class="<?= classeAtiva($paginaAtual, 'cliente.php') ?>">Minha conta</a>
                        <a href="meus-pedidos.php" class="<?= classeAtiva($paginaAtual, 'meus-pedidos.php') ?>">Meus pedidos</a>
                        <a href="teladadospessoais.php">Meus dados</a>
                        <a href="sair.php?trocar=1">Trocar perfil</a>
                        <a href="sair.php">Sair</a>
                    </div>
                </details>
            <?php else: ?>
                <a href="login.php" aria-label="Entrar">
                    <img src="imagens/login.png" alt="Entrar">
                </a>
            <?php endif; ?>
            <a href="carrinho-item.html" aria-label="Carrinho">
                <img src="imagens/carrinho-header.png" alt="">
            </a>
        </div>
    <?php endif; ?>
</header>