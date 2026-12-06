<?php

namespace App\Models;

use App\Core\Database;

class Usuario
{
    public static function buscarPorEmail($email)
    {
        $sql = 'SELECT * FROM usuarios WHERE email = :email';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['email' => $email]);

        $usuario = $stmt->fetch();
        return $usuario ?: null;
    }

    // Retorna o id do usuário criado
    public static function criar($nome, $email, $senha)
    {
        $sql = 'INSERT INTO usuarios (nome, email, senha_hash)
                VALUES (:nome, :email, :senha_hash)
                RETURNING id';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute([
            'nome' => $nome,
            'email' => $email,
            'senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
        ]);

        return (int) $stmt->fetchColumn();
    }
}
