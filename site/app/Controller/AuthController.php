<?php

namespace App\Site\Controller;

use App\Helper\Session;
use App\Model\Dao\UtilisateurDao;

class AuthController extends BaseController
{
    public function loginForm(array $params): void
    {
        $this->render('auth/login', ['error' => null]);
    }

    public function login(array $params): void
    {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        $utilisateur = (new UtilisateurDao())->findByLogin($login);

        if ($utilisateur === null || !password_verify($password, $utilisateur->motDePasse)) {
            $this->render('auth/login', ['error' => 'Login ou mot de passe incorrect.']);
            return;
        }

        Session::login($utilisateur->id, $utilisateur->login, $utilisateur->role);
        $this->redirect('/');
    }

    public function logout(array $params): void
    {
        Session::logout();
        $this->redirect('/');
    }
}
