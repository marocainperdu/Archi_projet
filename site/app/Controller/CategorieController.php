<?php

namespace App\Site\Controller;

use App\Model\Dao\ArticleDao;
use App\Model\Dao\CategorieDao;
use App\Model\Entity\Categorie;
use App\Site\Middleware\AuthGuard;

class CategorieController extends BaseController
{
    public function index(array $params): void
    {
        $categories = (new CategorieDao())->findAll();
        $this->render('categorie/index', ['categories' => $categories]);
    }

    public function show(array $params): void
    {
        $config = require __DIR__ . '/../../../src/Config/config.php';
        $perPage = $config['pagination']['articlesPerPage'];

        $categorieDao = new CategorieDao();
        $categorie = $categorieDao->find((int) $params['id']);

        if ($categorie === null) {
            http_response_code(404);
            echo 'Catégorie introuvable.';
            return;
        }

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $offset = ($page - 1) * $perPage;

        $articleDao = new ArticleDao();
        $articles = $articleDao->findByCategorie($categorie->id, $perPage, $offset);
        $total = $articleDao->countByCategorie($categorie->id);
        $totalPages = max(1, (int) ceil($total / $perPage));

        $this->render('categorie/show', [
            'categorie' => $categorie,
            'articles' => $articles,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }

    public function adminList(array $params): void
    {
        AuthGuard::requireEditeur();
        $categories = (new CategorieDao())->findAll();
        $this->render('categorie/admin_list', ['categories' => $categories]);
    }

    public function createForm(array $params): void
    {
        AuthGuard::requireEditeur();
        $this->render('categorie/form', ['categorie' => null]);
    }

    public function editForm(array $params): void
    {
        AuthGuard::requireEditeur();
        $categorie = (new CategorieDao())->find((int) $params['id']);
        $this->render('categorie/form', ['categorie' => $categorie]);
    }

    public function save(array $params): void
    {
        AuthGuard::requireEditeur();

        $id = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;
        $categorie = new Categorie($id, trim($_POST['libelle'] ?? ''));

        (new CategorieDao())->save($categorie);
        $this->redirect('/admin/categories');
    }

    public function delete(array $params): void
    {
        AuthGuard::requireEditeur();
        (new CategorieDao())->delete((int) $params['id']);
        $this->redirect('/admin/categories');
    }
}
