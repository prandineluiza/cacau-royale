<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$erroLogin = '';
$emailLogin = '';

if (!empty($_SESSION['usuario_id'])) {
    $tipoAtivo = $_SESSION['tipo_usuario'] ?? '';
    if ($tipoAtivo === 'administrador') {
        header('Location: geral.php');
        exit;
    }
    if ($tipoAtivo === 'usuario') {
        header('Location: inicio.php');
        exit;
    }

    unset($_SESSION['usuario_id'], $_SESSION['nome'], $_SESSION['tipo_usuario']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailEnviado = $_POST['email'] ?? '';
    $senhaEnviada = $_POST['senha'] ?? '';
    $emailLogin = is_string($emailEnviado) ? trim($emailEnviado) : '';
    $senhaLogin = is_string($senhaEnviada) ? $senhaEnviada : '';

    if ($emailLogin === '' || $senhaLogin === '') {
        $erroLogin = 'Informe seu e-mail e sua senha.';
    } elseif (!filter_var($emailLogin, FILTER_VALIDATE_EMAIL)) {
        $erroLogin = 'Informe um e-mail válido.';
    } else {
        require_once __DIR__ . '/conexao.php';

        $stmt = $conn->prepare(
            'SELECT id_usuario, nome, senha, tipo_usuario FROM usuarios WHERE email = ? LIMIT 1'
        );

        if (!$stmt) {
            error_log('Falha ao preparar consulta de login: ' . $conn->error);
            $erroLogin = 'Não foi possível fazer login no momento. Tente novamente.';
        } else {
            $stmt->bind_param('s', $emailLogin);

            if (!$stmt->execute()) {
                error_log('Falha ao executar consulta de login: ' . $stmt->error);
                $erroLogin = 'Não foi possível fazer login no momento. Tente novamente.';
            } else {
                $stmt->bind_result($idUsuario, $nomeUsuario, $senhaHash, $tipoUsuario);

                if ($stmt->fetch() && password_verify($senhaLogin, $senhaHash)) {
                    if ($tipoUsuario !== $tipoEsperado) {
                        $erroLogin = 'Esta conta não tem permissão para este tipo de acesso.';
                    } else {
                        session_regenerate_id(true);
                        $_SESSION['usuario_id'] = $idUsuario;
                        $_SESSION['nome'] = $nomeUsuario;
                        $_SESSION['tipo_usuario'] = $tipoUsuario;

                        $destino = $tipoUsuario === 'administrador' ? 'geral.php' : 'inicio.php';
                        if ($tipoUsuario === 'usuario' && ($_GET['redirect'] ?? '') === 'carrinho-item.html') {
                            $destino = 'carrinho-item.html';
                        }
                        $stmt->close();
                        header('Location: ' . $destino);
                        exit;
                    }
                } else {
                    $erroLogin = 'E-mail ou senha inválidos.';
                }
            }

            $stmt->close();
        }
    }
}
