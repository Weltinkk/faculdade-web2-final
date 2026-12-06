<h1>Criar conta</h1>

<?php foreach ($erros as $erro): ?>
    <p class="alerta erro"><?= e($erro) ?></p>
<?php endforeach; ?>

<form method="post" action="/registro" class="card" id="form-registro">
    <?= csrf_input() ?>

    <label>
        Nome
        <input type="text" name="nome" required minlength="2" maxlength="100" value="<?= e($nome) ?>">
    </label>

    <label>
        E-mail
        <input type="email" name="email" required maxlength="150" value="<?= e($email) ?>">
    </label>

    <label>
        Senha (mínimo 8 caracteres)
        <input type="password" name="senha" id="senha" required minlength="8">
    </label>

    <label>
        Confirmar senha
        <input type="password" name="senha_confirmacao" id="senha_confirmacao" required minlength="8">
    </label>

    <button>Cadastrar</button>

    <p>Já tem conta? <a href="/login">Entrar</a></p>
</form>
