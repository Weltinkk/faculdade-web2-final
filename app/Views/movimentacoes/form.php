<h1>Nova movimentação</h1>

<?php foreach ($erros as $erro): ?>
    <p class="alerta erro"><?= e($erro) ?></p>
<?php endforeach; ?>

<?php if (empty($produtos)): ?>
    <p class="alerta erro">
        Você precisa <a href="/produtos/novo">cadastrar um produto</a> antes de registrar movimentações.
    </p>
<?php endif; ?>

<form method="post" action="/movimentacoes" class="card" id="form-movimentacao">
    <?= csrf_input() ?>

    <label>
        Produto
        <select name="produto_id" id="produto" required>
            <option value="">Selecione...</option>
            <?php // data-saldo é usado pelo app.js para limitar a quantidade nas saídas ?>
            <?php foreach ($produtos as $produto): ?>
                <option value="<?= $produto['id'] ?>" data-saldo="<?= $produto['quantidade_atual'] ?>"
                    <?= $movimentacao['produto_id'] == $produto['id'] ? 'selected' : '' ?>>
                    <?= e($produto['sku'] . ' - ' . $produto['nome']) ?> (saldo: <?= $produto['quantidade_atual'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Tipo
        <select name="tipo" id="tipo" required>
            <option value="ENTRADA" <?= $movimentacao['tipo'] === 'ENTRADA' ? 'selected' : '' ?>>Entrada</option>
            <option value="SAIDA" <?= $movimentacao['tipo'] === 'SAIDA' ? 'selected' : '' ?>>Saída</option>
        </select>
    </label>

    <label>
        Quantidade
        <input type="number" name="quantidade" id="quantidade" required min="1" step="1"
               value="<?= e($movimentacao['quantidade']) ?>">
    </label>

    <label>
        Observação (opcional)
        <input type="text" name="observacao" maxlength="255" value="<?= e($movimentacao['observacao']) ?>"
               placeholder="Ex.: compra do fornecedor, venda, ajuste de inventário">
    </label>

    <div class="acoes">
        <button>Registrar</button>
        <a href="/movimentacoes">Cancelar</a>
    </div>
</form>
