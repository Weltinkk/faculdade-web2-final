<h1>Categorias</h1>

<p><a class="botao" href="/categorias/novo">Nova categoria</a></p>

<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Produtos</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($categorias)): ?>
            <tr>
                <td colspan="4">Nenhuma categoria cadastrada ainda.</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($categorias as $categoria): ?>
            <tr>
                <td><?= e($categoria['nome']) ?></td>
                <td><?= e($categoria['descricao']) ?></td>
                <td><?= $categoria['total_produtos'] ?></td>
                <td class="acoes-tabela">
                    <a href="/categorias/<?= $categoria['id'] ?>/editar">Editar</a>

                    <form method="post" action="/categorias/<?= $categoria['id'] ?>" class="inline"
                          data-confirmar="Tem certeza que deseja excluir esta categoria?">
                        <?= csrf_input() ?>
                        <?= method_input('DELETE') ?>
                        <button class="link perigo">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
