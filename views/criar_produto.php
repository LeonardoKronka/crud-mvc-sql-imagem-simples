<div class="form-container">
    <h2>Cadastrar Novo Produto</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Nome do Produto:</label>
        <input type="text" name="nome" required>

        <label>Descrição:</label>
        <textarea name="descricao" rows="3"></textarea>

        <label>Fornecedor:</label>
        <input type="text" name="fornecedor">

        <label>Fabricante:</label>
        <input type="text" name="fabricante">

        <label>Quantidade em Estoque:</label>
        <input type="number" name="quantidade" value="0">

        <label>Preço de Custo (R$):</label>
        <input type="number" step="0.01" name="preco" placeholder="0.00" required>

        <label>Margem de Lucro (%):</label>
        <input type="number" step="0.01" name="margem" placeholder="Ex: 30" required>

        <label>Status:</label>
        <select name="status_pro">
            <option value="Ativo">Ativo</option>
            <option value="Inativo">Inativo</option>
        </select>

        <label>Imagem do Produto:</label>
        <input type="file" name="imagem">

        <button type="submit" class="btn">Salvar Produto</button>
        <a href="index.php?acao=listar" class="btn" style="background: #6c757d; margin-top: 10px;">Voltar</a>
    </form>
</div>