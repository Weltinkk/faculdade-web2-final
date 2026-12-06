<?php

namespace App\Models;

use App\Core\Database;
use Throwable;

class Produto
{
    public static function listar($usuarioId, $categoriaId = null, $somenteAbaixoDoMinimo = false)
    {
        $sql = 'SELECT p.*, c.nome AS categoria_nome
                FROM produtos p
                INNER JOIN categorias c ON c.id = p.categoria_id
                WHERE p.usuario_id = :usuario_id';
        $parametros = ['usuario_id' => $usuarioId];

        // Filtro opcional por categoria
        if ($categoriaId) {
            $sql .= ' AND p.categoria_id = :categoria_id';
            $parametros['categoria_id'] = $categoriaId;
        }

        if ($somenteAbaixoDoMinimo) {
            $sql .= ' AND p.quantidade_atual < p.estoque_minimo';
        }

        $sql .= ' ORDER BY p.nome';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    public static function buscar($id, $usuarioId)
    {
        $sql = 'SELECT * FROM produtos WHERE id = :id AND usuario_id = :usuario_id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);

        $produto = $stmt->fetch();
        return $produto ?: null;
    }

    // Mesmo esquema de Categoria::nomeExiste
    public static function skuExiste($sku, $usuarioId, $ignorarId = 0)
    {
        $sql = 'SELECT COUNT(*) FROM produtos
                WHERE sku = :sku AND usuario_id = :usuario_id AND id <> :id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['sku' => $sku, 'usuario_id' => $usuarioId, 'id' => $ignorarId]);

        return $stmt->fetchColumn() > 0;
    }

    public static function temMovimentacoes($id)
    {
        $stmt = Database::conexao()->prepare('SELECT COUNT(*) FROM movimentacoes WHERE produto_id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetchColumn() > 0;
    }

    // Se tiver quantidade inicial, já registra a entrada no histórico
    // para o saldo do produto bater com as movimentações
    public static function criar($usuarioId, $produto)
    {
        $quantidadeInicial = (int) $produto['quantidade_inicial'];

        $db = Database::conexao();
        $db->beginTransaction();

        try {
            $sql = 'INSERT INTO produtos (sku, nome, quantidade_atual, estoque_minimo, categoria_id, usuario_id)
                    VALUES (:sku, :nome, :quantidade_atual, :estoque_minimo, :categoria_id, :usuario_id)
                    RETURNING id';

            $stmt = $db->prepare($sql);
            $stmt->execute([
                'sku' => $produto['sku'],
                'nome' => $produto['nome'],
                'quantidade_atual' => $quantidadeInicial,
                'estoque_minimo' => $produto['estoque_minimo'],
                'categoria_id' => $produto['categoria_id'],
                'usuario_id' => $usuarioId,
            ]);
            $id = (int) $stmt->fetchColumn();

            if ($quantidadeInicial > 0) {
                Movimentacao::inserir($usuarioId, $id, Movimentacao::ENTRADA, $quantidadeInicial,
                    $quantidadeInicial, 'Estoque inicial');
            }

            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    // A quantidade não muda aqui, só por movimentação
    public static function atualizar($id, $usuarioId, $produto)
    {
        $sql = 'UPDATE produtos
                SET sku = :sku,
                    nome = :nome,
                    estoque_minimo = :estoque_minimo,
                    categoria_id = :categoria_id
                WHERE id = :id AND usuario_id = :usuario_id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute([
            'sku' => $produto['sku'],
            'nome' => $produto['nome'],
            'estoque_minimo' => $produto['estoque_minimo'],
            'categoria_id' => $produto['categoria_id'],
            'id' => $id,
            'usuario_id' => $usuarioId,
        ]);
    }

    public static function excluir($id, $usuarioId)
    {
        $sql = 'DELETE FROM produtos WHERE id = :id AND usuario_id = :usuario_id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);
    }
}
