<?php

define('BASE_PATH', dirname(__DIR__));

// Carrega as classes automaticamente: App\Core\Router -> app/Core/Router.php
spl_autoload_register(function ($classe) {
    $caminho = str_replace(['App\\', '\\'], ['', '/'], $classe);
    $arquivo = BASE_PATH . '/app/' . $caminho . '.php';

    if (file_exists($arquivo)) {
        require $arquivo;
    }
});

require BASE_PATH . '/app/Core/helpers.php';

use App\Core\Auth;
use App\Core\Database;
use App\Core\Env;
use App\Core\Router;
use App\Controllers\AuthController;
use App\Controllers\CategoriaController;
use App\Controllers\MovimentacaoController;
use App\Controllers\ProdutoController;

Env::load(BASE_PATH . '/.env');

// Rodando local com "php -S", o próprio servidor entrega os arquivos de assets/.
// No container quem faz isso é o Caddy, e a requisição nem chega aqui.
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (php_sapi_name() === 'cli-server' && str_starts_with($caminho, '/assets/') && is_file(__DIR__ . $caminho)) {
    return false;
}

try {
    // Rota simples para conferir se a aplicação está conectando no banco
    if ($caminho === '/saude') {
        Database::conexao()->query('SELECT 1');
        echo 'ok';
        exit;
    }

    Auth::iniciarSessao();

    $router = new Router();

    $router->get('/', AuthController::class, 'home', false);
    $router->get('/login', AuthController::class, 'formLogin', false);
    $router->post('/login', AuthController::class, 'login', false);
    $router->get('/registro', AuthController::class, 'formRegistro', false);
    $router->post('/registro', AuthController::class, 'registrar', false);
    $router->post('/logout', AuthController::class, 'logout');

    $router->get('/categorias', CategoriaController::class, 'index');
    $router->get('/categorias/novo', CategoriaController::class, 'novo');
    $router->post('/categorias', CategoriaController::class, 'criar');
    $router->get('/categorias/{id}/editar', CategoriaController::class, 'editar');
    $router->put('/categorias/{id}', CategoriaController::class, 'atualizar');
    $router->delete('/categorias/{id}', CategoriaController::class, 'excluir');

    $router->get('/produtos', ProdutoController::class, 'index');
    $router->get('/produtos/novo', ProdutoController::class, 'novo');
    $router->post('/produtos', ProdutoController::class, 'criar');
    $router->get('/produtos/{id}/editar', ProdutoController::class, 'editar');
    $router->put('/produtos/{id}', ProdutoController::class, 'atualizar');
    $router->delete('/produtos/{id}', ProdutoController::class, 'excluir');

    // Movimentações não têm editar/excluir: são o histórico do estoque
    $router->get('/movimentacoes', MovimentacaoController::class, 'index');
    $router->get('/movimentacoes/nova', MovimentacaoController::class, 'nova');
    $router->post('/movimentacoes', MovimentacaoController::class, 'registrar');

    $router->executar();
} catch (Throwable $e) {
    error_log($e->getMessage() . ' em ' . $e->getFile() . ':' . $e->getLine());
    http_response_code(500);
    echo 'Ocorreu um erro inesperado. Tente novamente mais tarde.';
}
