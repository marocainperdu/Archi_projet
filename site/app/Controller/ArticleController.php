<?php

namespace App\Site\Controller;

use App\Model\Dao\ArticleDao;
use App\Model\Dao\CategorieDao;
use App\Model\Entity\Article;
use App\Site\Middleware\AuthGuard;

class ArticleController extends BaseController
{
    public function show(array $params): void
    {
        $dao = new ArticleDao();
        $article = $dao->find((int) $params['id']);

        if ($article === null) {
            http_response_code(404);
            echo 'Article introuvable.';
            return;
        }

        $this->render('article/detail', ['article' => $article]);
    }

    public function adminList(array $params): void
    {
        AuthGuard::requireEditeur();
        $articles = (new ArticleDao())->findAll();
        $this->render('article/admin_list', ['articles' => $articles]);
    }

    public function createForm(array $params): void
    {
        AuthGuard::requireEditeur();
        $categories = (new CategorieDao())->findAll();
        $this->render('article/form', ['article' => null, 'categories' => $categories]);
    }

    public function editForm(array $params): void
    {
        AuthGuard::requireEditeur();
        $article = (new ArticleDao())->find((int) $params['id']);
        $categories = (new CategorieDao())->findAll();
        $this->render('article/form', ['article' => $article, 'categories' => $categories]);
    }

    public function save(array $params): void
    {
        AuthGuard::requireEditeur();

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $article = new Article(
            $id,
            trim($_POST['titre'] ?? ''),
            trim($_POST['contenu'] ?? ''),
            null,
            null,
            (int) ($_POST['categorie'] ?? 0)
        );

        (new ArticleDao())->save($article);
        $this->redirect('/admin/articles');
    }

    public function delete(array $params): void
    {
        AuthGuard::requireEditeur();
        (new ArticleDao())->delete((int) $params['id']);
        $this->redirect('/admin/articles');
    }
}
