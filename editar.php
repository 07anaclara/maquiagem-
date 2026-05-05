<?php
include_once('conexao.php');

if (!empty($_GET['id'])) {
    $id = $_GET['id'];

    // Busca os dados do usuário atual
    $sqlSelect = "SELECT * FROM usuarios WHERE id = $id";
    $result = $conn->query($sqlSelect);

    if ($result->num_rows > 0) {
        $user_data = mysqli_fetch_assoc($result);
        $nome = $user_data['nome'];
        $data_nasc = $user_data['data_nascimento'];
    } else {
        header('Location: cadastro.php');
    }
}

// Lógica para salvar a alteração
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nome = $_POST['nome_usuario'];
    $data = $_POST['data_nasc'];

    $sqlUpdate = "UPDATE usuarios SET nome='$nome', data_nascimento='$data' WHERE id=$id";
    $result = $conn->query($sqlUpdate);
    
    header('Location: conteudo.html');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="css/styleCadastro.css">
</head>
<body>
    <main class="bg-cadastro">
        <form class="form-container" action="editar.php" method="POST">
            <h2>Editar Cadastro</h2>
            
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <div class="input-group">
                <label>Nome de usuário</label>
                <input type="text" name="nome_usuario" value="<?php echo $nome; ?>" required>
            </div>

            <div class="input-group">
                <label>Data de nascimento</label>
                <input type="date" name="data_nasc" value="<?php echo $data_nasc; ?>" required>
            </div>

            <button type="submit" name="update" class="btn-action">SALVAR ALTERAÇÕES</button>
            <a href="cadastro.php" style="display:block; text-align:center; margin-top:10px;">Cancelar</a>
        </form>

        <script>

function salvarNome() {
    const nome = document.getElementById('usuario').value;
    localStorage.setItem('nomeUsuario', nome);
}
</script>
    </main>
</body>
</html>


