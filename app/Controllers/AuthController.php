<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function home()
    {
        if (Auth::estaLogado()) {
            $this->redirecionar('/produtos');
        }
        $this->redirecionar('/login');
    }

    public function formLogin()
    {
        $this->view('auth/login', ['erro' => null]);
    }

    public function login()
    {
        $email = strtolower($this->campo('email'));
        $senha = $_POST['senha'] ?? '';

        $usuario = Usuario::buscarPorEmail($email);

        if (!$usuario || !password_verify($senha, $usuario['senha_hash'])) {
            $this->view('auth/login', ['erro' => 'E-mail ou senha inválidos.']);
            return;
        }

        Auth::entrar($usuario['id'], $usuario['nome']);
        $this->redirecionar('/produtos');
    }

    public function formRegistro()
    {
        $this->view('auth/registro', ['erros' => [], 'nome' => '', 'email' => '']);
    }

    public function registrar()
    {
        $nome = $this->campo('nome');
        $email = strtolower($this->campo('email'));
        $senha = $_POST['senha'] ?? '';
        $confirmacao = $_POST['senha_confirmacao'] ?? '';

        $erros = [];

        if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
            $erros[] = 'O nome deve ter entre 2 e 100 caracteres.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $erros[] = 'Informe um e-mail válido.';
        }
        if (strlen($senha) < 8) {
            $erros[] = 'A senha precisa ter pelo menos 8 caracteres.';
        }
        if ($senha !== $confirmacao) {
            $erros[] = 'As senhas não conferem.';
        }
        if (empty($erros) && Usuario::buscarPorEmail($email)) {
            $erros[] = 'Este e-mail já está cadastrado.';
        }

        if (!empty($erros)) {
            $this->view('auth/registro', ['erros' => $erros, 'nome' => $nome, 'email' => $email]);
            return;
        }

        $id = Usuario::criar($nome, $email, $senha);
        Auth::entrar($id, $nome);

        $this->mensagem('sucesso', 'Conta criada com sucesso!');
        $this->redirecionar('/produtos');
    }

    public function logout()
    {
        Auth::sair();
        $this->redirecionar('/login');
    }
}
