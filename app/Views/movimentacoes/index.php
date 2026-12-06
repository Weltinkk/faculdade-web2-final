<h1>Movimentações</h1>

<div class="barra">
    <a class="botao" href="/movimentacoes/nova<?= $filtro ? '?produto_id=' . $filtro : '' ?>">Nova movimentação</a>

    <form method="get" action="/movimentacoes" class="filtros">
        <select name="produto_id" data-autoenviar>
            <option value="">Todos os produtos</option>
            <?php foreach ($produtos as $produto): ?>
                <option value="<?= $produto['id'] ?>" <?= $filtro == $produto['id'] ? 'selected' : '' ?>>
                    <?= e($produto['sku'] . ' - ' . $produto['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Data</th>
            <th>Produto</th>
            <th>Tipo</th>
            <th>Quantidade</th>
            <th>Saldo após</th>
            <th>Observação</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($movimentacoes)): ?>
            <tr>
                <td colspan="6">Nenhuma movimentação registrada.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($movimentacoes as $movimentacao): ?>
            <tr>
                <td><?= $movimentacao['data_formatada'] ?></td>
                <td><?= e($movimentacao['sku'] . ' - ' . $movimentacao['produto_nome']) ?></td>
                <td>
                    <?php if ($movimentacao['tipo'] === 'ENTRADA'): ?>
                        <span class="etiqueta entrada">Entrada</span>
                    <?php else: ?>
                        <span class="etiqueta saida">Saída</span>
                    <?php endif; ?>
                </td>
                <td><?= $movimentacao['quantidade'] ?></td>
                <td><?= $movimentacao['saldo_apos'] ?></td>
                <td><?= e($movimentacao['observacao']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
