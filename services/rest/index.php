<?php

require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/Router.php';

use App\Rest\Controller\ArticleApiController;
use App\Router;

$router = new Router();
$controller = new ArticleApiController();

$router->get('/articles', fn ($p) => $controller->all($p));
$router->get('/articles/categories', fn ($p) => $controller->byCategories($p));
$router->get('/categories/{id}/articles', fn ($p) => $controller->byCategorie($p));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
