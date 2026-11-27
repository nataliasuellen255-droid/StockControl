<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Auth extends BaseController
{
    // Abre a tela de cadastro
    public function cadastro()
    {
        return view('auth/cadastro');
    }

    // Salva o usuário
    public function salvar()
    {
        $regras = [
            'nome' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[usuarios.email]',
            'senha' => 'required|min_length[6]',
        ];

        if (!$this->validate($regras)) {
            return redirect()->back()
                ->withInput()
                ->with('erros', $this->validator->getErrors());
        }

        $usuarioModel = new UsuarioModel();

        $usuarioModel->insert([
            'nome' => $this->request->getPost('nome'),
            'email' => $this->request->getPost('email'),
            'senha' => password_hash(
                $this->request->getPost('senha'),
                PASSWORD_DEFAULT
            )
        ]);

        return redirect()->to('/login')
            ->with('sucesso', 'Cadastro realizado com sucesso!');
    }

    // Abre a tela de login
    public function login()
    {
        return view('auth/login');
    }

    // Verifica o login
    public function entrar()
    {
        $usuarioModel = new UsuarioModel();

        $usuario = $usuarioModel
            ->where('email', $this->request->getPost('email'))
            ->first();

        if (!$usuario || !password_verify(
            $this->request->getPost('senha'),
            $usuario['senha']
        )) {
            return redirect()->back()
                ->with('erro', 'E-mail ou senha incorretos.');
        }

     // Regenera o identificador da sessão por segurança
session()->regenerate(true);

// Salva os dados do usuário na sessão
session()->set([
    'usuario_id' => $usuario['id'],
    'usuario_nome' => $usuario['nome'],
    'logado' => true
]);
        return redirect()->to('/produtos');
    }

    // Encerra a sessão
    public function sair()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}