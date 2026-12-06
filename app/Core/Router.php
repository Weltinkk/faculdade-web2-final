<?php

namespace App\Core;

class Router
{
    private $rotas = [];

    public function get($caminho, $controller, $acao, $exigeLogin = true)
    {
        $this->adicionar('GET', $caminho, $controller, $acao, $exigeLogin);
    }

    public function post($caminho, $controller, $acao, $exigeLogin = true)
    {
        $this->adicionar('POST', $caminho, $controller, $acao, $exigeLogin);
    }

    public function put($caminho, $controller, $acao, $exigeLogin = true)
    {
        $this->adicionar('PUT', $caminho, $controller, $acao, $exigeLogin);
    }

    public function delete($caminho, $controller, $acao, $exigeLogin = true)
    {
        $this->adicionar('DELETE', $caminho, $controller, $acao, $exigeLogin);
    }

    private function adicionar($metodo, $caminho, $controller, $acao, $exigeLogin)
    {
        // Transforma "/produtos/{id}/editar" em uma regex que aceita só números no lugar do {id}
        $padrao = '#^' . str_replace('{id}', '([0-9]+)', $caminho) . '$#';

        $this->rotas[] = [
            'metodo' => $metodo,
            'padrao' => $padrao,
            'controller' => $controller,
            'acao' => $acao,
            'exigeLogin' => $exigeLogin,
        ];
    }

    public function executar()
    {
        $metodo = $_SERVER['REQUEST_METHOD'];

        // Formulário HTML só envia GET e POST, então PUT e DELETE vêm no campo _method
        if ($metodo === 'POST' && isset($_POST['_method'])) {
            $metodo = strtoupper($_POST['_method']);
        }

        $caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $caminho = rtrim($caminho, '/');
        if ($caminho === '') {
            $caminho = '/';
        }

        foreach ($this->rotas as $rota) {
            if ($rota['metodo'] !== $metodo) {
                continue;
            }
            if (!preg_match($rota['padrao'], $caminho, $partes)) {
                continue;
            }

            if ($rota['exigeLogin'] && !Auth::estaLogado()) {
                header('Location: /login');
                exit;
            }

            if ($metodo !== 'GET' && !csrf_valido()) {
                http_response_code(403);
                echo 'Sua sessão expirou. Volte para a página anterior e tente de novo.';
                exit;
            }

            $controller = new $rota['controller']();
            $acao = $rota['acao'];

            // $partes[0] é o caminho inteiro; se a rota tiver {id}, ele está em $partes[1]
            if (isset($partes[1])) {
                $controller->$acao((int) $partes[1]);
            } else {
                $controller->$acao();
            }
            return;
        }

        $controller = new Controller();
        $controller->naoEncontrado();
    }
}
