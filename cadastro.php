<?php
session_start();
include_once('conexao.php');

// Processa o formulário de cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome_usuario'] ?? '');
    $data_nasc = trim($_POST['data_nasc'] ?? '');

    if ($nome !== '' && $data_nasc !== '') {
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, data_nascimento) VALUES (?, ?)");
        $stmt->bind_param('ss', $nome, $data_nasc);
        $stmt->execute();

        $_SESSION['nome_usuario'] = $nome;
        $_SESSION['usuario_id'] = $conn->insert_id;

        $stmt->close();
        header('Location: conteudo.php');
        exit;
    }
}

$sql = "SELECT * FROM usuarios ORDER BY id DESC";
$result = $conn->query($sql);
?>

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
    <main class="bg-cadastro">
        <section class="form-panel">
            <form class="form-container" action="cadastro.php" method="POST">
                <h2 class="title-cadastro">Cadastro de usuário</h2>

                <div class="input-group">
                    <label for="nome_usuario">Nome</label>
                    <input id="nome_usuario" type="text" name="nome_usuario" placeholder="Digite seu nome" required>
                </div>

                <div class="input-group">
                    <label for="data_nasc">Data de nascimento</label>
                    <input id="data_nasc" type="date" name="data_nasc" required>
                </div>

                <button type="submit" class="btn-action">Cadastrar</button>
            </form>

            <div class="login-prompt">
                <p>Já tem cadastro?</p>
                <a href="login.php" class="btn-action">Entrar</a>
            </div>
        </section>

        <section class="users-section">
            <h2 class="section-title">Usuários cadastrados</h2>
            <div class="table-wrapper">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Data de nascimento</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while ($user_data = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user_data['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($user_data['data_nascimento']); ?></td>
                                    <td>
                                        <a href="editar.php?id=<?php echo $user_data['id']; ?>" class="btn-edit">Editar</a>
                                        <a href="excluir.php?id=<?php echo $user_data['id']; ?>" class="btn-delete" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="empty-state">Nenhum usuário cadastrado ainda.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
