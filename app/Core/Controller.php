<?php

namespace App\Core;

class Controller
{
    protected function view($pagina, $dados = [])
    {
        // Monta o caminho antes do extract, porque ele pode sobrescrever variáveis
        // (o formulário de cadastro, por exemplo, passa um campo chamado "nome")
        $arquivoView = BASE_PATH . '/app/Views/' . $pagina . '.php';

        // Cada chave de $dados vira uma variável dentro da view
        extract($dados);

        // Renderiza a página primeiro e depois coloca ela dentro do layout
        ob_start();
        require $arquivoView;
        $conteudo = ob_get_clean();

        require BASE_PATH . '/app/Views/layout.php';
    }

    protected function redirecionar($caminho)
    {
        header('Location: ' . $caminho);
        exit;
    }

    protected function mensagem($tipo, $texto)
    {
        $_SESSION['mensagem'] = ['tipo' => $tipo, 'texto' => $texto];
    }

    protected function campo($nome)
    {
        return trim($_POST[$nome] ?? '');
    }

    public function naoEncontrado()
    {
        http_response_code(404);
        $this->view('404');
        exit;
    }
}
