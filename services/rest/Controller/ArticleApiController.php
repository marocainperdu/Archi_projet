<?php

namespace App\Rest\Controller;

use App\Helper\ResponseFormatter;
use App\Model\Dao\ArticleDao;
use App\Model\Dao\CategorieDao;

class ArticleApiController
{
    private function format(): string
    {
        $format = strtolower($_GET['format'] ?? 'json');
        return $format === 'xml' ? 'xml' : 'json';
    }

    public function all(array $params): void
    {
        $articles = array_map(fn ($a) => $a->toArray(), (new ArticleDao())->findAll());
        ResponseFormatter::send($articles, $this->format(), 'articles');
    }

    public function byCategories(array $params): void
    {
        $categories = (new CategorieDao())->findAll();
        $articleDao = new ArticleDao();

        $result = [];
        foreach ($categories as $categorie) {
            $result[] = [
                'id' => $categorie->id,
                'libelle' => $categorie->libelle,
                'articles' => array_map(fn ($a) => $a->toArray(), $articleDao->findByCategorie($categorie->id)),
            ];
        }

        ResponseFormatter::send($result, $this->format(), 'categories');
    }

    public function byCategorie(array $params): void
    {
        $categorieId = (int) $params['id'];
        $articles = array_map(fn ($a) => $a->toArray(), (new ArticleDao())->findByCategorie($categorieId));
        ResponseFormatter::send($articles, $this->format(), 'articles');
    }
}
