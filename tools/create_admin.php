<?php

require __DIR__ . '/../src/bootstrap.php';

use App\Model\Dao\UtilisateurDao;
use App\Model\Entity\Utilisateur;

function prompt(string $label): string
{
    echo $label;
    return trim(fgets(STDIN));
}

echo "Création d'un administrateur\n";
$nom = prompt('Nom : ');
$prenom = prompt('Prénom : ');
$login = prompt('Login : ');
$password = prompt('Mot de passe : ');

$dao = new UtilisateurDao();

if ($dao->findByLogin($login) !== null) {
    fwrite(STDERR, "Erreur : ce login existe déjà.\n");
    exit(1);
}

$utilisateur = new Utilisateur(
    null,
    $nom,
    $prenom,
    $login,
    password_hash($password, PASSWORD_BCRYPT),
    Utilisateur::ROLE_ADMINISTRATEUR
);

$id = $dao->save($utilisateur);
echo "Administrateur créé avec l'id {$id}.\n";
