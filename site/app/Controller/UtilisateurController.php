<?php

namespace App\Site\Controller;

use App\Helper\Session;
use App\Model\Dao\UtilisateurDao;
use App\Model\Entity\Utilisateur;
use App\Site\Middleware\AuthGuard;

class UtilisateurController extends BaseController
{
    public function index(array $params): void
    {
        AuthGuard::requireAdmin();
        $utilisateurs = (new UtilisateurDao())->findAll();
        $this->render('utilisateur/list', ['utilisateurs' => $utilisateurs]);
    }

    public function createForm(array $params): void
    {
        AuthGuard::requireAdmin();
        $this->render('utilisateur/form', ['utilisateur' => null]);
    }

    public function editForm(array $params): void
    {
        AuthGuard::requireAdmin();
        $utilisateur = (new UtilisateurDao())->find((int) $params['id']);
        $this->render('utilisateur/form', ['utilisateur' => $utilisateur]);
    }

    public function save(array $params): void
    {
        AuthGuard::requireAdmin();

        $dao = new UtilisateurDao();
        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $password = $_POST['password'] ?? '';

        $utilisateur = new Utilisateur(
            $id,
            trim($_POST['nom'] ?? ''),
            trim($_POST['prenom'] ?? ''),
            trim($_POST['login'] ?? ''),
            '',
            $_POST['role'] ?? Utilisateur::ROLE_EDITEUR
        );

        if ($id === null) {
            $utilisateur->motDePasse = password_hash($password, PASSWORD_BCRYPT);
            $dao->save($utilisateur);
        } else {
            $dao->save($utilisateur);
            if ($password !== '') {
                $dao->updatePassword($id, password_hash($password, PASSWORD_BCRYPT));
            }
        }

        $this->redirect('/admin/utilisateurs');
    }

    public function delete(array $params): void
    {
        AuthGuard::requireAdmin();

        $id = (int) $params['id'];
        if ($id === Session::userId()) {
            http_response_code(400);
            echo 'Vous ne pouvez pas supprimer votre propre compte.';
            return;
        }

        (new UtilisateurDao())->delete($id);
        $this->redirect('/admin/utilisateurs');
    }
}
