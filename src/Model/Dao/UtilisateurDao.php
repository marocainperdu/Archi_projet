<?php

namespace App\Model\Dao;

use App\Model\Database;
use App\Model\Entity\Utilisateur;
use PDO;

class UtilisateurDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM Utilisateur ORDER BY nom, prenom');
        return array_map([Utilisateur::class, 'fromRow'], $stmt->fetchAll());
    }

    public function find(int $id): ?Utilisateur
    {
        $stmt = $this->pdo->prepare('SELECT * FROM Utilisateur WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? Utilisateur::fromRow($row) : null;
    }

    public function findByLogin(string $login): ?Utilisateur
    {
        $stmt = $this->pdo->prepare('SELECT * FROM Utilisateur WHERE login = ?');
        $stmt->execute([$login]);
        $row = $stmt->fetch();
        return $row ? Utilisateur::fromRow($row) : null;
    }

    public function save(Utilisateur $utilisateur): int
    {
        if ($utilisateur->id === null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO Utilisateur (nom, prenom, login, motDePasse, role) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $utilisateur->nom,
                $utilisateur->prenom,
                $utilisateur->login,
                $utilisateur->motDePasse,
                $utilisateur->role,
            ]);
            return (int) $this->pdo->lastInsertId();
        }

        $stmt = $this->pdo->prepare(
            'UPDATE Utilisateur SET nom = ?, prenom = ?, login = ?, role = ? WHERE id = ?'
        );
        $stmt->execute([
            $utilisateur->nom,
            $utilisateur->prenom,
            $utilisateur->login,
            $utilisateur->role,
            $utilisateur->id,
        ]);
        return $utilisateur->id;
    }

    public function updatePassword(int $id, string $motDePasseHash): void
    {
        $stmt = $this->pdo->prepare('UPDATE Utilisateur SET motDePasse = ? WHERE id = ?');
        $stmt->execute([$motDePasseHash, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM Utilisateur WHERE id = ?');
        $stmt->execute([$id]);
    }
}
