<?php

namespace App\Core;

use SessionHandlerInterface;

// Guarda as sessões na tabela "sessoes" em vez de arquivos.
// O PHP chama esses métodos sozinho depois do session_set_save_handler().
class SessaoBanco implements SessionHandlerInterface
{
    public function open(string $caminho, string $nome): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $stmt = Database::conexao()->prepare('SELECT dados FROM sessoes WHERE id = :id');
        $stmt->execute(['id' => $id]);

        $dados = $stmt->fetchColumn();
        return $dados === false ? '' : $dados;
    }

    public function write(string $id, string $dados): bool
    {
        $sql = 'INSERT INTO sessoes (id, dados, atualizado_em)
                VALUES (:id, :dados, NOW())
                ON CONFLICT (id) DO UPDATE SET dados = EXCLUDED.dados, atualizado_em = NOW()';

        $stmt = Database::conexao()->prepare($sql);
        return $stmt->execute(['id' => $id, 'dados' => $dados]);
    }

    public function destroy(string $id): bool
    {
        $stmt = Database::conexao()->prepare('DELETE FROM sessoes WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    // Apaga sessões que ficaram sem uso por mais tempo que o limite do PHP
    public function gc(int $tempoMaximo): int|false
    {
        $sql = 'DELETE FROM sessoes WHERE atualizado_em < NOW() - make_interval(secs => :segundos)';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute(['segundos' => $tempoMaximo]);

        return $stmt->rowCount();
    }
}
