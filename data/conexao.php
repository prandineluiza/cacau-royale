<?php 

$host = "localhost";
$dbname = "cacau_royale"; // Tente usar sem hífens, igual ao seu comando SQL original
$user = "root";
$password = "root"; // No XAMPP padrão, a senha do root costuma ser vazia (em branco)

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

if (!$conn->set_charset("utf8mb4")) {
    printf("Erro ao carregar o conjunto de caracteres utf8mb4: %s\n", $conn->error);
    exit();
}
?>