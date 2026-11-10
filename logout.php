<?php
session_start();

// Limpa a sessão sem apagar o cadastro do usuário
session_unset();
session_destroy();

// Redireciona para a página inicial ou de login
header('Location: index.php');
exit;
