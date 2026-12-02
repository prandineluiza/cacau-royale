<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario_id'])) {
    header('Location: login-adm.php');
    exit;
}

if (($_SESSION['tipo_usuario'] ?? '') !== 'administrador') {
    header('Location: inicio.php');
    exit;
}
