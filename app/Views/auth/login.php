<h1>Entrar</h1>

<?php if ($erro): ?>
    <p class="alerta erro"><?= e($erro) ?></p>
<?php endif; ?>

<form method="post" action="/login" class="card">
    <?= csrf_input() ?>

    <label>
        E-mail
        <input type="email" name="email" required maxlength="150" autofocus>
    </label>

    <label>
        Senha
        <input type="password" name="senha" required>
    </label>

    <button>Entrar</button>

    <p>Ainda não tem conta? <a href="/registro">Cadastre-se</a></p>
</form>
