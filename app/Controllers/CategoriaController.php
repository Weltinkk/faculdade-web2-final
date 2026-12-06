<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::listar(Auth::usuarioId());

        $this->view('categorias/index', ['categorias' => $categorias]);
    }

    public function novo()
    {
        $this->view('categorias/form', ['categoria' => null, 'erros' => []]);
    }

    public function criar()
    {
        $categoria = [
            'nome' => $this->campo('nome'),
            'descricao' => $this->campo('descricao'),
        ];

        $erros = $this->validar($categoria);

        if (!empty($erros)) {
            $this->view('categorias/form', ['categoria' => $categoria, 'erros' => $erros]);
            return;
        }

        Categoria::criar(Auth::usuarioId(), $categoria['nome'], $categoria['descricao']);

        $this->mensagem('sucesso', 'Categoria cadastrada.');
        $this->redirecionar('/categorias');
    }

    public function editar($id)
    {
        $categoria = Categoria::buscar($id, Auth::usuarioId());
        if (!$categoria) {
            $this->naoEncontrado();
        }

        $this->view('categorias/form', ['categoria' => $categoria, 'erros' => []]);
    }

    public function atualizar($id)
    {
        if (!Categoria::buscar($id, Auth::usuarioId())) {
            $this->naoEncontrado();
        }

        $categoria = [
            'id' => $id,
            'nome' => $this->campo('nome'),
            'descricao' => $this->campo('descricao'),
        ];

        $erros = $this->validar($categoria, $id);

        if (!empty($erros)) {
            $this->view('categorias/form', ['categoria' => $categoria, 'erros' => $erros]);
            return;
        }

        Categoria::atualizar($id, Auth::usuarioId(), $categoria['nome'], $categoria['descricao']);

        $this->mensagem('sucesso', 'Categoria atualizada.');
        $this->redirecionar('/categorias');
    }

    public function excluir($id)
    {
        if (!Categoria::buscar($id, Auth::usuarioId())) {
            $this->naoEncontrado();
        }

        // O banco também bloqueia (ON DELETE RESTRICT), mas assim dá pra mostrar uma mensagem melhor
        if (Categoria::temProdutos($id)) {
            $this->mensagem('erro', 'Não é possível excluir uma categoria que ainda tem produtos.');
            $this->redirecionar('/categorias');
        }

        Categoria::excluir($id, Auth::usuarioId());

        $this->mensagem('sucesso', 'Categoria excluída.');
        $this->redirecionar('/categorias');
    }

    private function validar($categoria, $id = 0)
    {
        $erros = [];

        if ($categoria['nome'] === '' || mb_strlen($categoria['nome']) > 80) {
            $erros[] = 'O nome é obrigatório e deve ter no máximo 80 caracteres.';
        } elseif (Categoria::nomeExiste($categoria['nome'], Auth::usuarioId(), $id)) {
            $erros[] = 'Você já tem uma categoria com esse nome.';
        }

        if (mb_strlen($categoria['descricao']) > 255) {
            $erros[] = 'A descrição deve ter no máximo 255 caracteres.';
        }

        return $erros;
    }
}
