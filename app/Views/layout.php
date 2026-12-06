<?php
use App\Core\Auth;

// A mensagem aparece uma vez só e depois é apagada da sessão
$mensagem = $_SESSION['mensagem'] ?? null;
unset($_SESSION['mensagem']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Controle de Estoque</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header>
        <strong>Controle de Estoque</strong>

        <?php if (Auth::estaLogado()): ?>
            <nav>
                <a href="/produtos">Produtos</a>
                <a href="/categorias">Categorias</a>
                <a href="/movimentacoes">Movimentações</a>
                <span>Olá, <?= e($_SESSION['usuario_nome']) ?></span>
                <form method="post" action="/logout" class="inline">
                    <?= csrf_input() ?>
                    <button class="link">Sair</button>
                </form>
            </nav>
        <?php endif; ?>
    </header>

    <main>
        <?php if ($mensagem): ?>
            <p class="alerta <?= $mensagem['tipo'] ?>"><?= e($mensagem['texto']) ?></p>
        <?php endif; ?>

        <?= $conteudo ?>
    </main>

    <script src="/assets/app.js"></script>
</body>
</html>
