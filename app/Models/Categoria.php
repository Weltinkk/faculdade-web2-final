<?php

namespace App\Models;

use App\Core\Database;

class Categoria
{
    // Lista as categorias do usuário junto com a quantidade de produtos de cada uma
    public static function listar($usuarioId)
    {
        $sql = 'SELECT c.id, c.nome, c.descricao, COUNT(p.id) AS total_produtos
                FROM categorias c
                LEFT JOIN produtos p ON p.categoria_id = c.id
                WHERE c.usuario_id = :usuario_id
                GROUP BY c.id, c.nome, c.descricao
                ORDER BY c.nome';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['usuario_id' => $usuarioId]);

        return $stmt->fetchAll();
    }

    public static function buscar($id, $usuarioId)
    {
        $sql = 'SELECT * FROM categorias WHERE id = :id AND usuario_id = :usuario_id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);

        $categoria = $stmt->fetch();
        return $categoria ?: null;
    }

    // Compara sem diferenciar maiúsculas ("Bebidas" e "bebidas" contam como iguais).
    // $ignorarId serve para a edição: a própria categoria não conta como duplicada.
    public static function nomeExiste($nome, $usuarioId, $ignorarId = 0)
    {
        $sql = 'SELECT COUNT(*) FROM categorias
                WHERE LOWER(nome) = LOWER(:nome) AND usuario_id = :usuario_id AND id <> :id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['nome' => $nome, 'usuario_id' => $usuarioId, 'id' => $ignorarId]);

        return $stmt->fetchColumn() > 0;
    }

    public static function temProdutos($id)
    {
        $stmt = Database::conexao()->prepare('SELECT COUNT(*) FROM produtos WHERE categoria_id = :id');
        $stmt->execute(['id' => $id]);

        return $stmt->fetchColumn() > 0;
    }

    public static function criar($usuarioId, $nome, $descricao)
    {
        $sql = 'INSERT INTO categorias (nome, descricao, usuario_id)
                VALUES (:nome, :descricao, :usuario_id)';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute([
            'nome' => $nome,
            'descricao' => $descricao !== '' ? $descricao : null,
            'usuario_id' => $usuarioId,
        ]);
    }

    public static function atualizar($id, $usuarioId, $nome, $descricao)
    {
        $sql = 'UPDATE categorias SET nome = :nome, descricao = :descricao
                WHERE id = :id AND usuario_id = :usuario_id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute([
            'nome' => $nome,
            'descricao' => $descricao !== '' ? $descricao : null,
            'id' => $id,
            'usuario_id' => $usuarioId,
        ]);
    }

    public static function excluir($id, $usuarioId)
    {
        $sql = 'DELETE FROM categorias WHERE id = :id AND usuario_id = :usuario_id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['id' => $id, 'usuario_id' => $usuarioId]);
    }
}
