<div class="header-dashboard">
    <h2>Painel Administrativo</h2>
    <div>
        <a href="index.php?acao=criar" class="btn btn-new">+ Novo Usuário</a>
        <a href="index.php?acao=criar_produto" class="btn btn-new" style="background: var(--primary);">+ Novo Produto</a>
    </div>
</div>

<h3>👥 Usuários do Sistema</h3>
<table>
    <tr>
        <th>Foto</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Papel</th>
        <th>Ações</th>
    </tr>
    <?php foreach ($usuarios as $u): ?>
    <tr>
        <td><img src="<?= $u['imagem'] ?>" class="img-perfil"></td>
        <td><strong><?= $u['nome'] ?></strong></td>
        <td><?= $u['email'] ?></td>
        <td><span style="background:#eee; padding:3px 8px; border-radius:5px; font-size:0.8em;"><?= $u['papel'] ?></span></td>
        <td>
            <a href="index.php?acao=editar&id=<?= $u['id'] ?>">✏️</a>
            <a href="index.php?acao=excluir&id=<?= $u['id'] ?>" onclick="return confirm('Tem certeza?')">🗑️</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<br><br>

<h3>📦 Catálogo de Produtos</h3>
<div class="product-grid">
    <?php foreach ($produtos as $p): ?>
    <div class="card">
        <img src="<?= $p['imagem'] ?>">
        <h4><?= $p['nome'] ?></h4>
        <p><small><?= $p['fabricante'] ?></small></p>
        <div class="price">R$ <?= number_format($p['valor_venda'], 2, ',', '.') ?></div>
        <p>Qtd: <?= $p['quantidade'] ?> | <span style="color:green"><?= $p['status_pro'] ?></span></p>
        <hr>
        <a href="index.php?acao=editar_produto&id=<?= $p['id'] ?>">Editar</a> | 
        <a href="index.php?acao=excluir_produto&id=<?= $p['id'] ?>">Excluir</a>
    </div>
    <?php endforeach; ?>
</div>