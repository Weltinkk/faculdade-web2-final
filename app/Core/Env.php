<?php

namespace App\Core;

class Env
{
    // Lê o arquivo .env (só existe em ambiente local).
    // Em produção as variáveis já vêm configuradas no painel da Vercel.
    public static function load($arquivo)
    {
        if (!file_exists($arquivo)) {
            return;
        }

        $linhas = file($arquivo, FILE_IGNORE_NEW_LINES);

        foreach ($linhas as $linha) {
            $linha = trim($linha);

            if ($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')) {
                continue;
            }

            [$nome, $valor] = explode('=', $linha, 2);
            $nome = trim($nome);

            // Se a variável já existe no ambiente, ela tem prioridade sobre o .env
            if (getenv($nome) === false) {
                putenv($nome . '=' . trim($valor));
            }
        }
    }

    public static function get($nome, $padrao = '')
    {
        $valor = getenv($nome);

        // Dependendo de como o PHP é executado, a variável pode estar só em $_ENV ou $_SERVER
        if ($valor === false) {
            $valor = $_ENV[$nome] ?? $_SERVER[$nome] ?? $padrao;
        }
        return $valor;
    }
}
