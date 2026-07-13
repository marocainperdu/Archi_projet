<?php

namespace App\Site\Controller;

use App\Helper\Session;
use App\Model\Dao\TokenDao;
use App\Site\Middleware\AuthGuard;

class TokenController extends BaseController
{
    public function index(array $params): void
    {
        AuthGuard::requireAdmin();
        $tokens = (new TokenDao())->findAll();
        $this->render('token/list', ['tokens' => $tokens, 'nouveauJeton' => $_GET['nouveau'] ?? null]);
    }

    public function generate(array $params): void
    {
        AuthGuard::requireAdmin();

        $description = trim($_POST['description'] ?? '');
        $valeur = (new TokenDao())->create($description, Session::userId());

        $this->redirect('/admin/tokens?nouveau=' . urlencode($valeur));
    }

    public function revoke(array $params): void
    {
        AuthGuard::requireAdmin();
        (new TokenDao())->revoke((int) $params['id']);
        $this->redirect('/admin/tokens');
    }
}
