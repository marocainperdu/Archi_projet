# Site d'actualité — Architecture Logicielle

Site d'actualité en PHP natif (MVC + DAO), avec un service SOAP (gestion des utilisateurs) et un service REST (lecture des articles), plus un client Python consommant le SOAP.

## Prérequis

- PHP 8.x avec extensions : `pdo_mysql`, `soap`, `mbstring`, `xml`
- MySQL/MariaDB
- Python 3 avec `pip`

## Installation

### 1. Base de données

```bash
mysql -u root -p < db/mglsi_news.sql
mysql -u root -p < db/02_users_tokens.sql
```

Crée la base `mglsi_news`, les tables `Article`/`Categorie` (avec données de démo) et `Utilisateur`/`Token`, ainsi que l'utilisateur MySQL `mglsi_user` (mot de passe `passer`) utilisé par `src/Config/config.php`.

### 2. Premier compte administrateur

```bash
php tools/create_admin.php
```

Suivre les invites (nom, prénom, login, mot de passe).

## Lancement

Trois serveurs PHP indépendants + le client Python :

```bash
# Site web (port 8000)
php -S localhost:8000 -t site/public

# Service REST (port 8001)
php -S localhost:8001 -t services/rest

# Service SOAP (port 8002)
php -S localhost:8002 -t services/soap
```

```bash
# Client Python
cd client
pip install -r requirements.txt
python cli.py
```

## Vérification

- **Site** : ouvrir `http://localhost:8000`, parcourir l'accueil (pagination suivant/précédent), ouvrir un article, filtrer par catégorie. Se connecter (`/login`) avec le compte admin créé, gérer articles/catégories (`/admin/articles`, `/admin/categories`), gérer les utilisateurs et générer un jeton (`/admin/utilisateurs`, `/admin/tokens`).
- **REST** :
  ```bash
  curl "http://localhost:8001/articles?format=json"
  curl "http://localhost:8001/articles/categories?format=xml"
  curl "http://localhost:8001/categories/1/articles?format=json"
  ```
- **SOAP** :
  ```bash
  curl http://localhost:8002/UserService.wsdl
  ```
  Puis tester avec le client Python ou un script `SoapClient` ad hoc.
- **Client Python** : se connecter avec le login admin, coller le jeton généré sur `/admin/tokens`, tester lister/ajouter/modifier/supprimer un utilisateur, vérifier le résultat sur `/admin/utilisateurs`.

## Architecture

- `src/` — couche partagée (Model/DAO, Router, helpers) réutilisée par le site, le REST et le SOAP
- `site/` — MVC de l'interface web (Controller/View/Middleware)
- `services/rest/` et `services/soap/` — adaptateurs fins au-dessus des mêmes DAO
- `client/` — application cliente Python (zeep) pour la gestion des utilisateurs via SOAP
- `db/` — scripts SQL (schéma + données de démo)
- `tools/` — scripts CLI d'administration
