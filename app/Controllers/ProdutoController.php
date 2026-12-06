<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Categoria;
use App\Models\Produto;

class ProdutoController extends Controller
{
    // Limite do tipo INTEGER do PostgreSQL
    const QUANTIDADE_MAXIMA = 2147483647;

    public function index()
    {
        $filtro = null;
        if (!empty($_GET['categoria_id'])) {
            $filtro = (int) $_GET['categoria_id'];
        }

        $this->view('produtos/index', [
            'produtos' => Produto::listar(Auth::usuarioId(), $filtro),
            'categorias' => Categoria::listar(Auth::usuarioId()),
            'filtro' => $filtro,
        ]);
    }

    public function novo()
    {
        $this->mostrarFormulario(null, []);
    }

    public function criar()
    {
        $produto = $this->dadosDoFormulario();
        $erros = $this->validar($produto);

        if (!empty($erros)) {
            $this->mostrarFormulario($produto, $erros);
            return;
        }

        Produto::criar(Auth::usuarioId(), $produto);

        $this->mensagem('sucesso', 'Produto cadastrado.');
        $this->redirecionar('/produtos');
    }

    public function editar($id)
    {
        $produto = Produto::buscar($id, Auth::usuarioId());
        if (!$produto) {
            $this->naoEncontrado();
        }

        $this->mostrarFormulario($produto, []);
    }

    public function atualizar($id)
    {
        if (!Produto::buscar($id, Auth::usuarioId())) {
            $this->naoEncontrado();
        }

        $produto = $this->dadosDoFormulario();
        $produto['id'] = $id;

        $erros = $this->validar($produto, $id);

        if (!empty($erros)) {
            $this->mostrarFormulario($produto, $erros);
            return;
        }

        Produto::atualizar($id, Auth::usuarioId(), $produto);

        $this->mensagem('sucesso', 'Produto atualizado.');
        $this->redirecionar('/produtos');
    }

    public function excluir($id)
    {
        if (!Produto::buscar($id, Auth::usuarioId())) {
            $this->naoEncontrado();
        }

        Produto::excluir($id, Auth::usuarioId());

        $this->mensagem('sucesso', 'Produto excluído.');
        $this->redirecionar('/produtos');
    }

    private function mostrarFormulario($produto, $erros)
    {
        $this->view('produtos/form', [
            'produto' => $produto,
            'erros' => $erros,
            'categorias' => Categoria::listar(Auth::usuarioId()),
        ]);
    }

    private function dadosDoFormulario()
    {
        return [
            'sku' => $this->campo('sku'),
            'nome' => $this->campo('nome'),
            'quantidade_atual' => $this->campo('quantidade_atual'),
            'estoque_minimo' => $this->campo('estoque_minimo'),
            'categoria_id' => $this->campo('categoria_id'),
        ];
    }

    private function validar($produto, $id = 0)
    {
        $erros = [];

        if ($produto['sku'] === '' || mb_strlen($produto['sku']) > 40) {
            $erros[] = 'O SKU é obrigatório e deve ter no máximo 40 caracteres.';
        } elseif (Produto::skuExiste($produto['sku'], Auth::usuarioId(), $id)) {
            $erros[] = 'Você já tem um produto com esse SKU.';
        }

        if ($produto['nome'] === '' || mb_strlen($produto['nome']) > 120) {
            $erros[] = 'O nome é obrigatório e deve ter no máximo 120 caracteres.';
        }

        if (!$this->inteiroValido($produto['quantidade_atual'])) {
            $erros[] = 'A quantidade atual deve ser um número inteiro, zero ou maior.';
        }
        if (!$this->inteiroValido($produto['estoque_minimo'])) {
            $erros[] = 'O estoque mínimo deve ser um número inteiro, zero ou maior.';
        }

        // Garante que a categoria existe e pertence ao usuário logado
        if (!Categoria::buscar((int) $produto['categoria_id'], Auth::usuarioId())) {
            $erros[] = 'Selecione uma categoria válida.';
        }

        return $erros;
    }

    private function inteiroValido($valor)
    {
        $opcoes = ['options' => ['min_range' => 0, 'max_range' => self::QUANTIDADE_MAXIMA]];

        return filter_var($valor, FILTER_VALIDATE_INT, $opcoes) !== false;
    }
}
