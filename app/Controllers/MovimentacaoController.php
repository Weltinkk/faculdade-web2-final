<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\EstoqueException;
use App\Models\Movimentacao;
use App\Models\Produto;

class MovimentacaoController extends Controller
{
    public function index()
    {
        $filtro = null;
        if (!empty($_GET['produto_id'])) {
            $filtro = (int) $_GET['produto_id'];
        }

        $this->view('movimentacoes/index', [
            'movimentacoes' => Movimentacao::listar(Auth::usuarioId(), $filtro),
            'produtos' => Produto::listar(Auth::usuarioId()),
            'filtro' => $filtro,
        ]);
    }

    public function nova()
    {
        // Vindo do botão "Movimentar" da listagem, o produto já chega selecionado
        $movimentacao = [
            'produto_id' => $_GET['produto_id'] ?? '',
            'tipo' => Movimentacao::ENTRADA,
            'quantidade' => '',
            'observacao' => '',
        ];

        $this->mostrarFormulario($movimentacao, []);
    }

    public function registrar()
    {
        $movimentacao = [
            'produto_id' => $this->campo('produto_id'),
            'tipo' => $this->campo('tipo'),
            'quantidade' => $this->campo('quantidade'),
            'observacao' => $this->campo('observacao'),
        ];

        $erros = $this->validar($movimentacao);

        if (empty($erros)) {
            try {
                Movimentacao::registrar(
                    Auth::usuarioId(),
                    (int) $movimentacao['produto_id'],
                    $movimentacao['tipo'],
                    (int) $movimentacao['quantidade'],
                    $movimentacao['observacao']
                );

                $this->mensagem('sucesso', 'Movimentação registrada.');
                $this->redirecionar('/movimentacoes?produto_id=' . (int) $movimentacao['produto_id']);
            } catch (EstoqueException $e) {
                $erros[] = $e->getMessage();
            }
        }

        $this->mostrarFormulario($movimentacao, $erros);
    }

    private function mostrarFormulario($movimentacao, $erros)
    {
        $this->view('movimentacoes/form', [
            'movimentacao' => $movimentacao,
            'erros' => $erros,
            'produtos' => Produto::listar(Auth::usuarioId()),
        ]);
    }

    private function validar($movimentacao)
    {
        $erros = [];

        if (!Produto::buscar((int) $movimentacao['produto_id'], Auth::usuarioId())) {
            $erros[] = 'Selecione um produto válido.';
        }

        if (!in_array($movimentacao['tipo'], [Movimentacao::ENTRADA, Movimentacao::SAIDA], true)) {
            $erros[] = 'Selecione o tipo: entrada ou saída.';
        }

        if (!$this->inteiroValido($movimentacao['quantidade'], 1)) {
            $erros[] = 'A quantidade deve ser um número inteiro maior que zero.';
        }

        if (mb_strlen($movimentacao['observacao']) > 255) {
            $erros[] = 'A observação deve ter no máximo 255 caracteres.';
        }

        return $erros;
    }
}
