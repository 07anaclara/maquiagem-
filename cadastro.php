<?php
include_once('conexao.php');
$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);
?>

<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php while($user_data = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $user_data['nome']; ?></td>
                <td>

                <td>
                    <a href="editar.php?id=<?php echo $user_data['id']; ?>" class="btn-edit">Editar</a>
                    <a href="excluir.php?id=<?php echo $user_data['id']; ?>" 
                    class="btn-delete" 
                    onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                </td>  
        <?php endwhile; ?>
    </tbody>
</table>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastro - Beleza</title>
<link rel="stylesheet" href="css/styleCadastro.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

