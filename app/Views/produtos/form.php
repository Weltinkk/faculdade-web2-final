<?php
$editando = isset($produto['id']);
$acao = $editando ? '/produtos/' . $produto['id'] : '/produtos';
?>

<h1><?= $editando ? 'Editar produto' : 'Novo produto' ?></h1>

<?php foreach ($erros as $erro): ?>
    <p class="alerta erro"><?= e($erro) ?></p>
<?php endforeach; ?>

<?php if (empty($categorias)): ?>
    <p class="alerta erro">
        Você precisa <a href="/categorias/novo">cadastrar uma categoria</a> antes de cadastrar produtos.
    </p>
<?php endif; ?>

<form method="post" action="<?= $acao ?>" class="card">
    <?= csrf_input() ?>
    <?php if ($editando): ?>
        <?= method_input('PUT') ?>
    <?php endif; ?>

    <label>
        SKU
        <input type="text" name="sku" required maxlength="40" value="<?= e($produto['sku'] ?? '') ?>">
    </label>

    <label>
        Nome
        <input type="text" name="nome" required maxlength="120" value="<?= e($produto['nome'] ?? '') ?>">
    </label>

    <label>
        Categoria
        <select name="categoria_id" required>
            <option value="">Selecione...</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria['id'] ?>" <?= ($produto['categoria_id'] ?? '') == $categoria['id'] ? 'selected' : '' ?>>
                    <?= e($categoria['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Quantidade atual
        <input type="number" name="quantidade_atual" required min="0" step="1"
               value="<?= e($produto['quantidade_atual'] ?? 0) ?>">
    </label>

    <label>
        Estoque mínimo
        <input type="number" name="estoque_minimo" required min="0" step="1"
               value="<?= e($produto['estoque_minimo'] ?? 0) ?>">
    </label>

    <div class="acoes">
        <button>Salvar</button>
        <a href="/produtos">Cancelar</a>
    </div>
</form>
