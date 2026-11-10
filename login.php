<?php
session_start();
include_once('conexao.php');

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome_usuario'] ?? '');

    if ($nome !== '') {
        $sql = "SELECT id, nome FROM usuarios WHERE nome = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $nome);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user_data = $result->fetch_assoc();
            $_SESSION['usuario_id'] = $user_data['id'];
            $_SESSION['nome_usuario'] = $user_data['nome'];
            header('Location: conteudo.php');
            exit;
        } else {
            $erro = 'Usuário não encontrado. Verifique o nome cadastrado.';
        }

        $stmt->close();
    } else {
        $erro = 'Informe o nome do usuário para entrar.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - Beleza</title>
    <link rel="stylesheet" href="css/styleCadastro.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <main class="bg-cadastro">
        <section class="form-panel">
            <form class="form-container" action="login.php" method="POST">
                <h2 class="title-cadastro">Entrar</h2>

                <?php if ($erro !== ''): ?>
                    <p class="form-error">
                        <?php echo htmlspecialchars($erro); ?>
                    </p>
                <?php endif; ?>

                <div class="input-group">
                    <label for="nome_usuario">Nome</label>
                    <input id="nome_usuario" type="text" name="nome_usuario" placeholder="Digite seu nome cadastrado" required>
                </div>

                <button type="submit" class="btn-action">Entrar</button>

                <p class="login-note">
                    Não tem cadastro? <a href="cadastro.php">Cadastre-se aqui</a>
                </p>
            </form>
        </section>
    </main>
</body>
</html>
