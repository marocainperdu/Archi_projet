<?php

namespace App\Site\Controller;

use App\Model\Dao\ArticleDao;

class HomeController extends BaseController
{
    public function index(array $params): void
    {
        $config = require __DIR__ . '/../../../src/Config/config.php';
        $perPage = $config['pagination']['articlesPerPage'];

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $offset = ($page - 1) * $perPage;

        $dao = new ArticleDao();
        $articles = $dao->findRecent($perPage, $offset);
        $total = $dao->count();
        $totalPages = max(1, (int) ceil($total / $perPage));

        $this->render('home/index', [
            'articles' => $articles,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }
}
