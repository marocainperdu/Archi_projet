<?php

namespace App\Site\Controller;

use App\Helper\Session;

abstract class BaseController
{
    protected function render(string $view, array $params = []): void
    {
        extract($params);
        $session = [
            'authenticated' => Session::isAuthenticated(),
            'role' => Session::role(),
            'login' => Session::loginName(),
        ];

        $contentFile = __DIR__ . "/../View/{$view}.php";
        require __DIR__ . '/../View/layout.php';
    }

    protected function redirect(string $path): void
    {
        header("Location: {$path}");
        exit;
    }
}
