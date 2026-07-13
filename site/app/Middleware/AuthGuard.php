<?php

namespace App\Site\Middleware;

use App\Helper\Session;
use App\Model\Entity\Utilisateur;

class AuthGuard
{
    public static function requireEditeur(): void
    {
        Session::start();
        if (!Session::isAuthenticated()) {
            header('Location: /login');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireEditeur();
        if (Session::role() !== Utilisateur::ROLE_ADMINISTRATEUR) {
            http_response_code(403);
            echo 'Accès réservé aux administrateurs.';
            exit;
        }
    }
}
