<h1>Produtos</h1>

<div class="barra">
    <a class="botao" href="/produtos/novo">Novo produto</a>

    <form method="get" action="/produtos">
        <select name="categoria_id" id="filtro-categoria">
            <option value="">Todas as categorias</option>
            <?php foreach ($categorias as $categoria): ?>
                <option value="<?= $categoria['id'] ?>" <?= $filtro == $categoria['id'] ? 'selected' : '' ?>>
                    <?= e($categoria['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>SKU</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Quantidade</th>
            <th>Mínimo</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($produtos)): ?>
            <tr>
                <td colspan="6">Nenhum produto encontrado.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($produtos as $produto): ?>
            <?php $estoqueBaixo = $produto['quantidade_atual'] < $produto['estoque_minimo']; ?>
            <tr class="<?= $estoqueBaixo ? 'estoque-baixo' : '' ?>">
                <td><?= e($produto['sku']) ?></td>
                <td><?= e($produto['nome']) ?></td>
                <td><?= e($produto['categoria_nome']) ?></td>
                <td>
                    <?= $produto['quantidade_atual'] ?>
                    <?php if ($estoqueBaixo): ?>
                        <span class="etiqueta">Estoque baixo</span>
                    <?php endif; ?>
                </td>
                <td><?= $produto['estoque_minimo'] ?></td>
                <td>
                    <a href="/produtos/<?= $produto['id'] ?>/editar">Editar</a>

                    <form method="post" action="/produtos/<?= $produto['id'] ?>" class="inline"
                          data-confirmar="Tem certeza que deseja excluir este produto?">
                        <?= csrf_input() ?>
                        <?= method_input('DELETE') ?>
                        <button class="link perigo">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
