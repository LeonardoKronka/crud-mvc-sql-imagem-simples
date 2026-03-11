<div class="login-container">
    <h2>Login do Sistema</h2>

    <?php if (isset($erro)) { ?>
        <p style="color:red; font-weight: bold;"><?php echo $erro; ?></p>
    <?php } ?>

    <form method="POST" action="index.php?acao=login">
        <label style="text-align: left; display: block; font-weight: bold;">Usuário / Login:</label>
        <input type="text" name="login" placeholder="Digite seu login" required>

        <label style="text-align: left; display: block; font-weight: bold;">Senha:</label>
        <input type="password" name="senha" placeholder="Digite sua senha" required>

        <button type="submit" class="btn">Entrar</button>
    </form>
</div>