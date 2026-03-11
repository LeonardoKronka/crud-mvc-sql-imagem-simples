<div class="form-container">
    <h2>Editar Usuário</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nome Completo:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>

        <label>E-mail:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>

        <label>Foto Atual:</label><br>
        <?php if ($usuario['imagem']): ?>
            <img src="<?= $usuario['imagem'] ?>" class="img-perfil" style="width: 80px; height: 80px;"><br><br>
        <?php else: ?>
            <p style="color: #666; font-size: 0.9em;">Sem imagem no momento.</p>
        <?php endif; ?>

        <label>Atualizar Foto de Perfil:</label>
        <input type="file" name="imagem">
        <input type="hidden" name="imagem_atual" value="<?= $usuario['imagem'] ?>">

        <button type="submit" class="btn">Atualizar Dados</button>
        <a href="index.php?acao=listar" class="btn" style="background: #6c757d; margin-top: 10px;">Cancelar</a>
    </form>
</div>