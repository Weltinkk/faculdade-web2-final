<?php

namespace App\Models;

use App\Core\Database;
use Throwable;

class Movimentacao
{
    const ENTRADA = 'ENTRADA';
    const SAIDA = 'SAIDA';

    // Limite do tipo INTEGER do PostgreSQL
    const QUANTIDADE_MAXIMA = 2147483647;

    public static function listar($usuarioId, $produtoId = null)
    {
        // A data é formatada já no fuso de Brasília, porque o Supabase guarda em UTC
        $sql = "SELECT m.*, p.sku, p.nome AS produto_nome,
                       to_char(m.data_hora AT TIME ZONE 'America/Sao_Paulo', 'DD/MM/YYYY HH24:MI') AS data_formatada
                FROM movimentacoes m
                INNER JOIN produtos p ON p.id = m.produto_id
                WHERE m.usuario_id = :usuario_id";
        $parametros = ['usuario_id' => $usuarioId];

        if ($produtoId) {
            $sql .= ' AND m.produto_id = :produto_id';
            $parametros['produto_id'] = $produtoId;
        }

        $sql .= ' ORDER BY m.data_hora DESC, m.id DESC';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll();
    }

    // Registra uma entrada ou saída e atualiza a quantidade do produto
    public static function registrar($usuarioId, $produtoId, $tipo, $quantidade, $observacao)
    {
        $db = Database::conexao();
        $db->beginTransaction();

        try {
            // O FOR UPDATE trava a linha do produto até o commit. Assim, se duas saídas
            // chegarem ao mesmo tempo, a segunda espera e já enxerga o saldo atualizado.
            $stmt = $db->prepare('SELECT nome, quantidade_atual FROM produtos
                                  WHERE id = :id AND usuario_id = :usuario_id
                                  FOR UPDATE');
            $stmt->execute(['id' => $produtoId, 'usuario_id' => $usuarioId]);
            $produto = $stmt->fetch();

            if (!$produto) {
                throw new EstoqueException('Produto não encontrado.');
            }

            $saldoAtual = (int) $produto['quantidade_atual'];

            if ($tipo === self::SAIDA) {
                if ($quantidade > $saldoAtual) {
                    throw new EstoqueException(
                        "Estoque insuficiente para \"{$produto['nome']}\": "
                        . "disponível $saldoAtual, solicitado $quantidade."
                    );
                }
                $novoSaldo = $saldoAtual - $quantidade;
            } else {
                $novoSaldo = $saldoAtual + $quantidade;

                if ($novoSaldo > self::QUANTIDADE_MAXIMA) {
                    throw new EstoqueException('Essa entrada ultrapassa a quantidade máxima permitida.');
                }
            }

            $stmt = $db->prepare('UPDATE produtos SET quantidade_atual = :saldo WHERE id = :id');
            $stmt->execute(['saldo' => $novoSaldo, 'id' => $produtoId]);

            self::inserir($usuarioId, $produtoId, $tipo, $quantidade, $novoSaldo, $observacao);

            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    // Só grava a linha no histórico. Quem chama é responsável pela transação
    // e por atualizar a quantidade do produto (ver registrar() e Produto::criar()).
    public static function inserir($usuarioId, $produtoId, $tipo, $quantidade, $saldoApos, $observacao)
    {
        $sql = 'INSERT INTO movimentacoes (produto_id, usuario_id, tipo, quantidade, saldo_apos, observacao)
                VALUES (:produto_id, :usuario_id, :tipo, :quantidade, :saldo_apos, :observacao)';

        $stmt = Database::conexao()->prepare($sql);
        $stmt->execute([
            'produto_id' => $produtoId,
            'usuario_id' => $usuarioId,
            'tipo' => $tipo,
            'quantidade' => $quantidade,
            'saldo_apos' => $saldoApos,
            'observacao' => $observacao !== '' ? $observacao : null,
        ]);
    }
}
