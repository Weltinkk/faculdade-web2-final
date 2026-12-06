<?php
// Se a categoria já tem id, é edição; senão é cadastro novo
$editando = isset($categoria['id']);
$acao = $editando ? '/categorias/' . $categoria['id'] : '/categorias';
?>

<h1><?= $editando ? 'Editar categoria' : 'Nova categoria' ?></h1>

<?php foreach ($erros as $erro): ?>
    <p class="alerta erro"><?= e($erro) ?></p>
<?php endforeach; ?>

<form method="post" action="<?= $acao ?>" class="card">
    <?= csrf_input() ?>
    <?php if ($editando): ?>
        <?= method_input('PUT') ?>
    <?php endif; ?>

    <label>
        Nome
        <input type="text" name="nome" required maxlength="80" value="<?= e($categoria['nome'] ?? '') ?>">
    </label>

    <label>
        Descrição
        <input type="text" name="descricao" maxlength="255" value="<?= e($categoria['descricao'] ?? '') ?>">
    </label>

    <div class="acoes">
        <button>Salvar</button>
        <a href="/categorias">Cancelar</a>
    </div>
</form>
