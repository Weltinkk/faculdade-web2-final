<?php

namespace App\Core;

use PDO;

class Database
{
    private static $conexao = null;

    // Abre a conexão só uma vez por requisição e reaproveita nas próximas chamadas
    public static function conexao()
    {
        if (self::$conexao === null) {
            $host = Env::get('DB_HOST');
            $porta = Env::get('DB_PORT', '5432');
            $banco = Env::get('DB_NAME');
            $sslmode = Env::get('DB_SSLMODE', 'require');

            $dsn = "pgsql:host=$host;port=$porta;dbname=$banco;sslmode=$sslmode";

            self::$conexao = new PDO($dsn, Env::get('DB_USER'), Env::get('DB_PASSWORD'));
            self::$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }

        return self::$conexao;
    }
}
