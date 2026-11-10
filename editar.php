<?php
session_start();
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

    if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_id'] == $id) {
        $_SESSION['nome_usuario'] = $nome;
    }
    
    header('Location: conteudo.php');
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuário</title>
    <link rel="stylesheet" href="css/styleCadastro.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <main class="bg-cadastro">
        <section class="form-panel">
            <form class="form-container" action="editar.php" method="POST">
                <h2 class="title-cadastro">Editar Cadastro</h2>
            
                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <div class="input-group">
                    <label for="nome_usuario">Nome de usuário</label>
                    <input id="nome_usuario" type="text" name="nome_usuario" value="<?php echo $nome; ?>" required>
                </div>

                <div class="input-group">
                    <label for="data_nasc">Data de nascimento</label>
                    <input id="data_nasc" type="date" name="data_nasc" value="<?php echo $data_nasc; ?>" required>
                </div>

                <button type="submit" name="update" class="btn-action">Salvar alterações</button>
                <a href="cadastro.php" class="cancel-link">Cancelar</a>
            </form>

            <script>

function salvarNome() {
    const nome = document.getElementById('usuario').value;
    localStorage.setItem('nomeUsuario', nome);
}
            </script>
        </section>
    </main>
</body>
</html>

