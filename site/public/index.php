<?php

require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/Router.php';

use App\Router;
use App\Site\Controller\ArticleController;
use App\Site\Controller\AuthController;
use App\Site\Controller\CategorieController;
use App\Site\Controller\HomeController;
use App\Site\Controller\TokenController;
use App\Site\Controller\UtilisateurController;

$router = new Router();

$home = new HomeController();
$router->get('/', fn ($p) => $home->index($p));

$article = new ArticleController();
$router->get('/articles/{id}', fn ($p) => $article->show($p));
$router->get('/admin/articles', fn ($p) => $article->adminList($p));
$router->get('/admin/articles/new', fn ($p) => $article->createForm($p));
$router->get('/admin/articles/{id}/edit', fn ($p) => $article->editForm($p));
$router->post('/admin/articles/save', fn ($p) => $article->save($p));
$router->post('/admin/articles/{id}/delete', fn ($p) => $article->delete($p));

$categorie = new CategorieController();
$router->get('/categories', fn ($p) => $categorie->index($p));
$router->get('/categories/{id}', fn ($p) => $categorie->show($p));
$router->get('/admin/categories', fn ($p) => $categorie->adminList($p));
$router->get('/admin/categories/new', fn ($p) => $categorie->createForm($p));
$router->get('/admin/categories/{id}/edit', fn ($p) => $categorie->editForm($p));
$router->post('/admin/categories/save', fn ($p) => $categorie->save($p));
$router->post('/admin/categories/{id}/delete', fn ($p) => $categorie->delete($p));

$auth = new AuthController();
$router->get('/login', fn ($p) => $auth->loginForm($p));
$router->post('/login', fn ($p) => $auth->login($p));
$router->get('/logout', fn ($p) => $auth->logout($p));

$utilisateur = new UtilisateurController();
$router->get('/admin/utilisateurs', fn ($p) => $utilisateur->index($p));
$router->get('/admin/utilisateurs/new', fn ($p) => $utilisateur->createForm($p));
$router->get('/admin/utilisateurs/{id}/edit', fn ($p) => $utilisateur->editForm($p));
$router->post('/admin/utilisateurs/save', fn ($p) => $utilisateur->save($p));
$router->post('/admin/utilisateurs/{id}/delete', fn ($p) => $utilisateur->delete($p));

$token = new TokenController();
$router->get('/admin/tokens', fn ($p) => $token->index($p));
$router->post('/admin/tokens/generate', fn ($p) => $token->generate($p));
$router->post('/admin/tokens/{id}/revoke', fn ($p) => $token->revoke($p));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
