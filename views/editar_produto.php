<div class="form-container">
    <h2>Editar Produto</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nome do Produto:</label>
        <input type="text" name="nome" value="<?= htmlspecialchars($produto['nome']) ?>" required>

        <label>Descrição:</label>
        <textarea name="descricao" rows="3"><?= htmlspecialchars($produto['descricao']) ?></textarea>

        <label>Fornecedor e Fabricante:</label>
        <div style="display: flex; gap: 10px;">
            <input type="text" name="fornecedor" value="<?= htmlspecialchars($produto['fornecedor']) ?>" placeholder="Fornecedor">
            <input type="text" name="fabricante" value="<?= htmlspecialchars($produto['fabricante']) ?>" placeholder="Fabricante">
        </div>

        <label>Estoque Atual:</label>
        <input type="number" name="quantidade" value="<?= $produto['quantidade'] ?>">

        <label>Valores (Preço Base / Margem %):</label>
        <div style="display: flex; gap: 10px;">
            <input type="number" step="0.01" name="preco" value="<?= $produto['preco'] ?>" required>
            <input type="number" step="0.01" name="margem" value="<?= $produto['margem'] ?>" required>
        </div>

        <label>Status:</label>
        <select name="status_pro">
            <option value="Ativo" <?= ($produto['status_pro'] == 'Ativo') ? 'selected' : '' ?>>Ativo</option>
            <option value="Inativo" <?= ($produto['status_pro'] == 'Inativo') ? 'selected' : '' ?>>Inativo</option>
        </select>

        <label>Imagem Atual:</label><br>
        <?php if ($produto['imagem']): ?>
            <img src="<?= $produto['imagem'] ?>" style="width: 150px; border-radius: 8px; margin-bottom: 10px;"><br>
        <?php else: ?>
            <p style="color: #666; font-size: 0.9em;">Sem imagem.</p>
        <?php endif; ?>

        <label>Nova Imagem (opcional):</label>
        <input type="file" name="imagem">
        <input type="hidden" name="imagem_atual" value="<?= $produto['imagem'] ?>">

        <button type="submit" class="btn">Atualizar Produto</button>
        <a href="index.php?acao=listar" class="btn" style="background: #6c757d; margin-top: 10px;">Cancelar</a>
    </form>
</div>