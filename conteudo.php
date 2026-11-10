<?php
session_start();
include_once('conexao.php');

$nome = $_SESSION['nome_usuario'] ?? '';
$usuario_id = $_SESSION['usuario_id'] ?? null;

if ($usuario_id) {
    $sql = "SELECT nome FROM usuarios WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $usuario_id);
    $stmt->execute();
    $stmt->bind_result($nome_result);

    if ($stmt->fetch()) {
        $nome = $nome_result;
    }
    $stmt->close();
}

if ($nome === '') {
    $sql = "SELECT nome FROM usuarios ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = mysqli_fetch_assoc($result);
        $nome = $row['nome'];
    } else {
        $nome = 'visitante';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Menu de Navegação - Tutorial</title>
<link rel="stylesheet" href="css/style-conteudo.css">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;display=swap" rel="stylesheet">
</head>
<body>

<main class="bg-conteudo">
    <header class="menu-container">
        <div class="topbar">
            <p class="saudacao">Olá, <span id="exibir-nome"><?php echo htmlspecialchars($nome); ?></span>!</p>
            <a href="logout.php" class="btn-logout">Sair</a>
        </div>
        <p class="eyebrow">SEU GUIA DE BELEZA</p>
        <h1 class="titulo-menu">Explore o universo da maquiagem</h1>
        <p class="intro-menu">Escolha um tema para aprender, descobrir produtos e criar sua próxima produção.</p>
    </header>
    <nav class="lista-links" aria-label="Tutoriais e recomendações">
        <a href="recomendacao1.html" class="item-link">
            <span class="item-text"><span class="item-categoria">Recomendações</span><span class="item-titulo">Base e corretivo</span><span class="item-descricao">Produtos essenciais para começar.</span></span>
            <span class="item-seta" aria-hidden="true">&rarr;</span>
        </a>
        <a href="recomendacao2.html" class="item-link">
            <span class="item-text"><span class="item-categoria">Recomendações</span><span class="item-titulo">Blush e sombras</span><span class="item-descricao">Cores e produtos para destacar o olhar.</span></span>
            <span class="item-seta" aria-hidden="true">&rarr;</span>
        </a>
        <a href="recomencao3.html" class="item-link">
            <span class="item-text"><span class="item-categoria">Recomendações</span><span class="item-titulo">Cílios e sobrancelhas</span><span class="item-descricao">Máscaras, lápis e géis para finalizar.</span></span>
            <span class="item-seta" aria-hidden="true">&rarr;</span>
        </a>
        <a href="preparacao.html" class="item-link">
            <span class="item-text"><span class="item-categoria">Preparação</span><span class="item-titulo">Preparo da pele</span><span class="item-descricao">Cuidados antes de começar a maquiagem.</span></span>
            <span class="item-seta" aria-hidden="true">&rarr;</span>
        </a>
        <a href="aplicacaodebase.html" class="item-link">
            <span class="item-text"><span class="item-categoria">Aplicação</span><span class="item-titulo">Base e corretivo</span><span class="item-descricao">Aprenda a uniformizar e corrigir a pele.</span></span>
            <span class="item-seta" aria-hidden="true">&rarr;</span>
        </a>
        <a href="aplicacaodeblush.html" class="item-link">
            <span class="item-text"><span class="item-categoria">Aplicação</span><span class="item-titulo">Blush</span><span class="item-descricao">Dê cor e dimensão ao rosto.</span></span>
            <span class="item-seta" aria-hidden="true">&rarr;</span>
        </a>
        <a href="sombra.html" class="item-link">
            <span class="item-text"><span class="item-categoria">Aplicação</span><span class="item-titulo">Esfumado simples</span><span class="item-descricao">Um passo a passo para realçar os olhos.</span></span>
            <span class="item-seta" aria-hidden="true">&rarr;</span>
        </a>
        <a href="batom.html" class="item-link">
            <span class="item-text"><span class="item-categoria">Finalização</span><span class="item-titulo">Batom</span><span class="item-descricao">Finalize sua produção com cor e estilo.</span></span>
            <span class="item-seta" aria-hidden="true">&rarr;</span>
        </a>
    </nav>
    <footer class="site-footer">
        <span class="footer-brand">Seu guia de beleza</span>
        <span>Aprenda no seu ritmo, valorize sua beleza.</span>
    </footer>
</main>

</body>
</html>
