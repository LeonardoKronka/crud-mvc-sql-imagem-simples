<?php
session_start();
include "app/config/conexao.php";
include "models/Usuario.php";
include "models/Produto.php"; 
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Gerenciador - SENAI</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <?php
    // Cabeçalho dinâmico: só aparece se o usuário estiver logado
    if (isset($_SESSION['adm'])) {
        echo "<div class='header-dashboard'>";
        echo "<div><strong>Bem-vindo(a), " . $_SESSION['adm'] . "</strong></div>";
        echo "<a href='index.php?acao=logout' class='btn' style='background: var(--secondary); width: auto;'>Sair</a>";
        echo "</div>";
    }
    
    // O Controller gerencia qual tela será exibida exatamente AQUI
    include "controllers/UsuarioController.php";
    ?>

</body>
</html>