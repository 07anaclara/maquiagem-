<?php
$host = "localhost";
$usuario_db = "root";
$senha = "1234"; 
$banco = "make";

$conn = new mysqli($host, $usuario_db, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
// Não feche a conexão aqui e não coloque lógica de formulário aqui.
?>