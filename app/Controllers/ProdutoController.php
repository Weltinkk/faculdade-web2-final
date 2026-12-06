<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Categoria;
use App\Models\Produto;

class ProdutoController extends Controller
{
    public function index()
    {
        $filtro = null;
        if (!empty($_GET['categoria_id'])) {
            $filtro = (int) $_GET['categoria_id'];
        }
        $abaixoDoMinimo = !empty($_GET['abaixo_minimo']);

        $this->view('produtos/index', [
            'produtos' => Produto::listar(Auth::usuarioId(), $filtro, $abaixoDoMinimo),
            'categorias' => Categoria::listar(Auth::usuarioId()),
            'filtro' => $filtro,
            'abaixoDoMinimo' => $abaixoDoMinimo,
        ]);
    }

    public function novo()
    {
        $this->mostrarFormulario(null, []);
    }

    public function criar()
    {
        $produto = $this->dadosDoFormulario();
        $produto['quantidade_inicial'] = $this->campo('quantidade_inicial');

        // Campo opcional: em branco conta como zero
        if ($produto['quantidade_inicial'] === '') {
            $produto['quantidade_inicial'] = '0';
        }

        $erros = $this->validar($produto);

        if (!$this->inteiroValido($produto['quantidade_inicial'])) {
            $erros[] = 'A quantidade inicial deve ser um número inteiro, zero ou maior.';
        }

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
        $produtoAtual = Produto::buscar($id, Auth::usuarioId());
        if (!$produtoAtual) {
            $this->naoEncontrado();
        }

        $produto = $this->dadosDoFormulario();
        $produto['id'] = $id;
        // Só para exibir no formulário caso tenha erro; a quantidade não é alterada aqui
        $produto['quantidade_atual'] = $produtoAtual['quantidade_atual'];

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

        // Apagar o produto apagaria junto o histórico de entradas e saídas
        if (Produto::temMovimentacoes($id)) {
            $this->mensagem('erro', 'Não é possível excluir um produto que já tem movimentações registradas.');
            $this->redirecionar('/produtos');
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
            // SKU sempre em maiúsculas, para "abc-1" e "ABC-1" não virarem dois produtos
            'sku' => strtoupper($this->campo('sku')),
            'nome' => $this->campo('nome'),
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

        if (!$this->inteiroValido($produto['estoque_minimo'])) {
            $erros[] = 'O estoque mínimo deve ser um número inteiro, zero ou maior.';
        }

        // Garante que a categoria existe e pertence ao usuário logado
        if (!Categoria::buscar((int) $produto['categoria_id'], Auth::usuarioId())) {
            $erros[] = 'Selecione uma categoria válida.';
        }

        return $erros;
    }
}
