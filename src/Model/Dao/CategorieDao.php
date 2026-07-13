<?php

namespace App\Model\Dao;

use App\Model\Database;
use App\Model\Entity\Categorie;
use PDO;

class CategorieDao
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM Categorie ORDER BY libelle');
        return array_map([Categorie::class, 'fromRow'], $stmt->fetchAll());
    }

    public function find(int $id): ?Categorie
    {
        $stmt = $this->pdo->prepare('SELECT * FROM Categorie WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? Categorie::fromRow($row) : null;
    }

    public function save(Categorie $categorie): int
    {
        if ($categorie->id === null) {
            $stmt = $this->pdo->prepare('INSERT INTO Categorie (libelle) VALUES (?)');
            $stmt->execute([$categorie->libelle]);
            return (int) $this->pdo->lastInsertId();
        }

        $stmt = $this->pdo->prepare('UPDATE Categorie SET libelle = ? WHERE id = ?');
        $stmt->execute([$categorie->libelle, $categorie->id]);
        return $categorie->id;
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM Categorie WHERE id = ?');
        $stmt->execute([$id]);
    }
}
