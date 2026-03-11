<div class="form-container">
    <h2>Cadastrar Novo Usuário</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nome Completo:</label>
        <input type="text" name="nome" placeholder="Digite o nome" required>

        <label>E-mail:</label>
        <input type="email" name="email" placeholder="exemplo@senai.br" required>

        <label>Login de Acesso:</label>
        <input type="text" name="login" placeholder="Nome de usuário" required>

        <label>Senha:</label>
        <input type="password" name="senha" placeholder="Crie uma senha forte" required>

        <label>Nível de Acesso (Papel):</label>
        <select name="papel" required>
            <option value="Cliente">Cliente</option>
            <option value="Administrador">Administrador</option>
        </select>

        <label>Foto de Perfil:</label>
        <input type="file" name="imagem">

        <button type="submit" class="btn">Salvar Usuário</button>
        <a href="index.php?acao=listar" class="btn" style="background: #6c757d; margin-top: 10px;">Voltar</a>
    </form>
</div>