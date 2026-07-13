<?php

namespace App\Soap;

use App\Model\Dao\UtilisateurDao;
use App\Model\Entity\Utilisateur;

class UserServiceHandler
{
    private UtilisateurDao $dao;

    public function __construct()
    {
        $this->dao = new UtilisateurDao();
    }

    public function authenticate(string $login, string $password): array
    {
        $utilisateur = $this->dao->findByLogin($login);

        if ($utilisateur === null || !password_verify($password, $utilisateur->motDePasse)) {
            return ['success' => false, 'role' => '', 'id' => 0];
        }

        return ['success' => true, 'role' => $utilisateur->role, 'id' => $utilisateur->id];
    }

    public function listUsers(string $token): array
    {
        TokenGuard::check($token);

        $users = array_map(fn (Utilisateur $u) => $this->toArray($u), $this->dao->findAll());
        return ['user' => $users];
    }

    public function addUser(string $token, string $nom, string $prenom, string $login, string $password, string $role): int
    {
        TokenGuard::check($token);

        $utilisateur = new Utilisateur(null, $nom, $prenom, $login, password_hash($password, PASSWORD_BCRYPT), $role);
        return $this->dao->save($utilisateur);
    }

    public function deleteUser(string $token, int $id): bool
    {
        TokenGuard::check($token);
        $this->dao->delete($id);
        return true;
    }

    public function modifyUser(string $token, int $id, string $nom, string $prenom, string $login, string $role): bool
    {
        TokenGuard::check($token);

        $utilisateur = new Utilisateur($id, $nom, $prenom, $login, '', $role);
        $this->dao->save($utilisateur);
        return true;
    }

    private function toArray(Utilisateur $u): array
    {
        return [
            'id' => $u->id,
            'nom' => $u->nom,
            'prenom' => $u->prenom,
            'login' => $u->login,
            'role' => $u->role,
        ];
    }
}
