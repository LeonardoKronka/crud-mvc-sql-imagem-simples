<?php
require_once "models/Usuario.php";

$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';

// PROTEÇÃO GLOBAL - copiar em todas as páginas protegidas
if (!isset($_SESSION['adm']) && $acao != 'login') {
    include "views/login.php";
    exit;
}

if ($acao == 'listar') {
    $usuarios = listarUsuarios();
    $produtos = listarProdutos(); 
    include "views/listar.php";
}

if ($acao == 'criar') {

    if ($_POST) {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $imagem = "";
        $login = $_POST['login'];
        $senha = $_POST['senha'];
        $papel = $_POST['papel'];

        if ($_FILES['imagem']['name']) {

            $imagem = "img/" . $_FILES['imagem']['name'];
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem);
        }

        inserirUsuario($nome, $email, $imagem, $login, $senha, $papel);

        header("Location: index.php");
    }

    include "views/criar.php";
}

if ($acao == 'editar') {

    $id = $_GET['id'];

    if ($_POST) {

        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $imagem = $_POST['imagem_atual'];

        if ($_FILES['imagem']['name']) {

            $imagem = "img/" . $_FILES['imagem']['name'];
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem);
        }

        atualizarUsuario($id, $nome, $email, $imagem);
        header("Location: index.php");
    }
    $usuario = buscarUsuario($id);
    include "views/editar.php";
}
if ($acao == 'excluir') {

    excluirUsuario($_GET['id']);
    header("Location: index.php");
}

if ($acao == 'login') {
    // Pegamos os dados do formulário
    $login = $_POST['login'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    // Consultamos o banco
    $usuario = login_adm($login, $senha);

    if ($usuario) {
        // CORREÇÃO: Vamos guardar o NOME na sessão em vez da imagem
        $_SESSION['adm'] = $usuario['nome']; 
        
        // Redireciona para o painel
        header("Location: index.php");
        exit;
    } else {
        // Se errar a senha, mostra a mensagem
        $erro = "Login ou senha inválidos!";
    }
}

if ($acao == 'logout') {
    $acao = $_GET['acao'] ?? '';
    if ($acao == 'logout') {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}

// ==========================================
// CONTROLLER DE PRODUTOS
// ==========================================

if ($acao == 'criar_produto') {
    if ($_POST) {
        $nome = $_POST['nome'];
        $descricao = $_POST['descricao'];
        $fornecedor = $_POST['fornecedor'];
        $quantidade = $_POST['quantidade'];
        $fabricante = $_POST['fabricante'];
        $preco = $_POST['preco'];
        $margem = $_POST['margem'];
        $status_pro = $_POST['status_pro'];
        $imagem = "";

        // Lógica de upload da imagem do produto
        if ($_FILES['imagem']['name']) {
            $imagem = "img/produtos/" . $_FILES['imagem']['name'];
            // Certifique-se de criar a pasta img/produtos/ no seu projeto!
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem);
        }

        // Chama a função que criamos no Model de Produto
        inserirProduto($nome, $descricao, $fornecedor, $quantidade, $fabricante, $preco, $margem, $status_pro, $imagem);

        header("Location: index.php");
        exit;
    }

    include "views/criar_produto.php";
}

// ==========================================
// ROTAS DE PRODUTOS (EDITAR E EXCLUIR)
// ==========================================

if ($acao == 'editar_produto') {
    $id = $_GET['id'];

    if ($_POST) {
        $nome = $_POST['nome'];
        $descricao = $_POST['descricao'];
        $fornecedor = $_POST['fornecedor'];
        $quantidade = $_POST['quantidade'];
        $fabricante = $_POST['fabricante'];
        $preco = $_POST['preco'];
        $margem = $_POST['margem'];
        $status_pro = $_POST['status_pro'];
        
        // Pega a imagem antiga caso o usuário não envie uma nova
        $imagem = $_POST['imagem_atual'];

        // Se o usuário enviou uma imagem nova, faz o upload
        if ($_FILES['imagem']['name']) {
            $imagem = "img/produtos/" . $_FILES['imagem']['name'];
            move_uploaded_file($_FILES['imagem']['tmp_name'], $imagem);
        }

        atualizarProduto($id, $nome, $descricao, $fornecedor, $quantidade, $fabricante, $preco, $margem, $status_pro, $imagem);
        header("Location: index.php");
        exit;
    }
    
    // Busca os dados atuais do produto para preencher o formulário
    $produto = buscarProduto($id);
    include "views/editar_produto.php";
}

if ($acao == 'excluir_produto') {
    excluirProduto($_GET['id']);
    header("Location: index.php");
    exit;
}