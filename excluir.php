<?php
include_once('conexao.php');

if(!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Usando Prepared Statement para segurança
    $sqlDelete = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sqlDelete);
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Redireciona de volta para a tela de cadastro/listagem
header('Location: cadastro.php');
exit();
?>