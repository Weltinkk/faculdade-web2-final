<?php

namespace App\Core;

class Auth
{
    public static function iniciarSessao()
    {
        $usandoHttps = ($_SERVER['HTTPS'] ?? '') === 'on'
            || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';

        session_set_cookie_params([
            'httponly' => true,
            'secure' => $usandoHttps,
            'samesite' => 'Lax',
        ]);
        session_set_save_handler(new SessaoBanco(), true);
        session_start();

        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
    }

    public static function estaLogado()
    {
        return isset($_SESSION['usuario_id']);
    }

    public static function usuarioId()
    {
        return $_SESSION['usuario_id'] ?? 0;
    }

    public static function entrar($id, $nome)
    {
        // Gera um novo id de sessão no login
        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario_nome'] = $nome;
    }

    public static function sair()
    {
        $_SESSION = [];
        session_destroy();
    }
}
