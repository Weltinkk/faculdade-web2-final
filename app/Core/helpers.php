<?php

// Escapa o texto antes de mostrar no HTML (evita XSS)
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function csrf_input()
{
    return '<input type="hidden" name="_csrf" value="' . e($_SESSION['csrf'] ?? '') . '">';
}

function csrf_valido()
{
    $tokenSessao = $_SESSION['csrf'] ?? '';
    $tokenEnviado = $_POST['_csrf'] ?? '';

    return $tokenSessao !== '' && hash_equals($tokenSessao, $tokenEnviado);
}

// Usado nos formulários de editar e excluir, já que o HTML não tem PUT/DELETE
function method_input($metodo)
{
    return '<input type="hidden" name="_method" value="' . $metodo . '">';
}
